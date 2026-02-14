<?php

namespace App\Http\Controllers\Admin;

use App\Enums\DataClassification;
use App\Http\Controllers\Controller;
use App\Models\Dataset;
use App\Models\GisLayer;
use App\Models\GisStyle;
use App\Services\GeoServerService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class GisLayerController extends Controller
{
    public function __construct(
        protected GeoServerService $geoServer
    ) {
        $this->authorizeResource(GisLayer::class, 'gis_layer');
    }

    public function index(Request $request): View
    {
        $query = GisLayer::with(['dataset'])->latest();

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('name', 'ilike', "%{$search}%")
                    ->orWhere('geoserver_layer_name', 'ilike', "%{$search}%")
                    ->orWhere('code', 'ilike', "%{$search}%");
            });
        }

        if ($request->filled('layer_type')) {
            $query->whereRaw("metadata->>'layer_type' = ?", [$request->layer_type]);
        }

        if ($request->filled('is_active')) {
            $query->where('status', $request->is_active === '1' ? 'active' : 'inactive');
        }

        return view('admin.gis-layers.index', [
            'layers' => $query->paginate(20)->withQueryString(),
            'layerTypes' => ['vector', 'raster', 'wms', 'wfs'],
        ]);
    }

    public function create(): View
    {
        return view('admin.gis-layers.create', [
            'datasets' => Dataset::orderBy('title')->get(),
            'styles' => GisStyle::where('is_active', true)->orderBy('name')->get(),
            'layerTypes' => ['vector', 'raster', 'wms', 'wfs'],
            'classifications' => DataClassification::cases(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $this->validateLayerRequest($request);
        $payload = $this->mapLegacyPayloadToSchema($validated);
        $payload['classification'] = DataClassification::from($payload['classification']);

        $layer = GisLayer::create($payload);
        $this->syncStyleRelation($layer, $validated);

        return redirect()
            ->route('admin.gis-layers.show', $layer)
            ->with('success', 'Couche SIG creee avec succes.');
    }

    public function show(GisLayer $gisLayer): View
    {
        $gisLayer->load(['dataset']);

        $geoServerInfo = null;
        if ($gisLayer->isActive() && $gisLayer->geoserver_published) {
            try {
                $geoServerInfo = $this->geoServer->getLayerInfo($gisLayer->layer_name);
            } catch (\Exception $e) {
                // Soft-fail: keep admin page usable if GeoServer is unavailable.
            }
        }

        return view('admin.gis-layers.show', [
            'layer' => $gisLayer,
            'geoServerInfo' => $geoServerInfo,
        ]);
    }

    public function edit(GisLayer $gisLayer): View
    {
        return view('admin.gis-layers.edit', [
            'layer' => $gisLayer,
            'datasets' => Dataset::orderBy('title')->get(),
            'styles' => GisStyle::where('is_active', true)->orderBy('name')->get(),
            'layerTypes' => ['vector', 'raster', 'wms', 'wfs'],
            'classifications' => DataClassification::cases(),
        ]);
    }

    public function update(Request $request, GisLayer $gisLayer): RedirectResponse
    {
        $validated = $this->validateLayerRequest($request, $gisLayer);
        $payload = $this->mapLegacyPayloadToSchema($validated, $gisLayer);
        $payload['classification'] = DataClassification::from($payload['classification']);

        $gisLayer->update($payload);
        $this->syncStyleRelation($gisLayer, $validated);

        return redirect()
            ->route('admin.gis-layers.show', $gisLayer)
            ->with('success', 'Couche SIG mise a jour avec succes.');
    }

    public function destroy(GisLayer $gisLayer): RedirectResponse
    {
        if ($gisLayer->geoserver_published) {
            try {
                $this->geoServer->deleteLayer(
                    $gisLayer->layer_name,
                    $gisLayer->geoserver_workspace,
                    $gisLayer->geoserver_store
                );
            } catch (\Exception $e) {
                logger()->warning("Erreur suppression GeoServer: {$e->getMessage()}");
            }
        }

        $gisLayer->delete();

        return redirect()
            ->route('admin.gis-layers.index')
            ->with('success', 'Couche SIG supprimee avec succes.');
    }

    public function sync(GisLayer $gisLayer): RedirectResponse
    {
        $this->authorize('sync', $gisLayer);

        try {
            $this->geoServer->publishLayer($gisLayer);
            $gisLayer->update(['last_synced_at' => now()]);

            return back()->with('success', 'Couche synchronisee avec GeoServer.');
        } catch (\Exception $e) {
            return back()->with('error', "Erreur de synchronisation: {$e->getMessage()}");
        }
    }

    public function toggle(GisLayer $gisLayer): RedirectResponse
    {
        $this->authorize('update', $gisLayer);

        $nextStatus = $gisLayer->is_active ? 'inactive' : 'active';
        $gisLayer->update(['status' => $nextStatus]);

        return back()->with('success', $nextStatus === 'active' ? 'Couche activee.' : 'Couche desactivee.');
    }

    private function validateLayerRequest(Request $request, ?GisLayer $existing = null): array
    {
        $uniqueRule = 'unique:gis_layers,geoserver_layer_name';
        if ($existing) {
            $uniqueRule .= ',' . $existing->id;
        }

        return $request->validate([
            'name' => 'required|string|max:255',
            'layer_name' => ['required', 'string', 'max:100', $uniqueRule],
            'layer_type' => 'required|in:vector,raster,wms,wfs',
            'description' => 'nullable|string',
            'dataset_id' => 'nullable|exists:datasets,id',
            'classification' => 'required|in:' . implode(',', array_column(DataClassification::cases(), 'value')),
            'geometry_type' => 'nullable|string|max:50',
            'srid' => 'nullable|integer',
            'style_name' => 'nullable|string|max:100',
            'style_id' => 'nullable|exists:gis_styles,id',
            'min_zoom' => 'nullable|integer|min:0|max:22',
            'max_zoom' => 'nullable|integer|min:0|max:22',
            'is_active' => 'nullable|boolean',
            'is_queryable' => 'nullable|boolean',
        ]);
    }

    private function mapLegacyPayloadToSchema(array $validated, ?GisLayer $existing = null): array
    {
        $layerName = trim($validated['layer_name']);
        $layerType = $validated['layer_type'];
        $isActive = (bool) ($validated['is_active'] ?? true);

        $metadata = $existing?->metadata ?? [];
        $metadata['layer_type'] = $layerType;
        $metadata['is_queryable'] = (bool) ($validated['is_queryable'] ?? true);

        $styleConfig = $existing?->style_config ?? [];
        if (!empty($validated['style_name'])) {
            $styleConfig['default_style'] = $validated['style_name'];
        }

        $code = $existing?->code;
        if (!$code) {
            $slug = preg_replace('/[^A-Z0-9_]/', '_', strtoupper($layerName));
            $baseCode = substr('LAYER_' . trim($slug, '_'), 0, 45);
            $code = $baseCode;
            $i = 1;
            while (GisLayer::where('code', $code)->exists()) {
                $code = substr($baseCode, 0, 45) . '_' . $i;
                $i++;
            }
        }

        return [
            'dataset_id' => $validated['dataset_id'] ?? null,
            'code' => $code,
            'name' => $validated['name'],
            'description' => $validated['description'] ?? null,
            'geometry_type' => strtoupper($validated['geometry_type'] ?? 'GEOMETRY'),
            'source_table' => $existing?->source_table ?? $layerName,
            'geometry_column' => $existing?->geometry_column ?? 'geom',
            'srid' => $validated['srid'] ?? 4326,
            'geoserver_workspace' => $existing?->geoserver_workspace ?? config('geoserver.workspace'),
            'geoserver_store' => $existing?->geoserver_store ?? config('geoserver.datastore'),
            'geoserver_layer_name' => $layerName,
            'style_config' => $styleConfig,
            'wms_enabled' => $layerType !== 'wfs',
            'wfs_enabled' => in_array($layerType, ['vector', 'wfs'], true),
            'wcs_enabled' => false,
            'min_zoom' => $validated['min_zoom'] ?? 0,
            'max_zoom' => $validated['max_zoom'] ?? 22,
            'classification' => $validated['classification'],
            'status' => $isActive ? 'active' : 'inactive',
            'metadata' => $metadata,
        ];
    }

    private function syncStyleRelation(GisLayer $layer, array $validated): void
    {
        $styleId = isset($validated['style_id']) ? (int) $validated['style_id'] : null;
        if (!$styleId) {
            return;
        }

        $style = GisStyle::find($styleId);
        if (!$style) {
            return;
        }

        $attachedStyleIds = $layer->styles()->pluck('gis_styles.id')->all();
        if (!empty($attachedStyleIds)) {
            $layer->styles()->updateExistingPivot($attachedStyleIds, ['is_default' => false]);
        }

        $layer->styles()->syncWithoutDetaching([
            $style->id => ['is_default' => true],
        ]);

        $styleConfig = $layer->style_config ?? [];
        $styleConfig['default_style'] = $style->code;
        $layer->update(['style_config' => $styleConfig]);
    }
}
