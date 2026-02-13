<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Dataset;
use App\Models\GisLayer;
use App\Services\GeoServerService;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;

class GisLayerController extends Controller
{
    public function __construct(
        protected GeoServerService $geoServer
    ) {
        $this->authorizeResource(GisLayer::class, 'gis_layer');
    }

    public function index(Request $request): View
    {
        $query = GisLayer::with(['dataset'])
            ->latest();

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('name', 'ilike', "%{$search}%")
                  ->orWhere('layer_name', 'ilike', "%{$search}%");
            });
        }

        if ($request->filled('layer_type')) {
            $query->where('layer_type', $request->layer_type);
        }

        if ($request->filled('is_active')) {
            $query->where('is_active', $request->is_active === '1');
        }

        $layers = $query->paginate(20)->withQueryString();

        return view('admin.gis-layers.index', [
            'layers' => $layers,
            'layerTypes' => ['vector', 'raster', 'wms', 'wfs'],
        ]);
    }

    public function create(): View
    {
        return view('admin.gis-layers.create', [
            'datasets' => Dataset::orderBy('title')->get(),
            'layerTypes' => ['vector', 'raster', 'wms', 'wfs'],
            'classifications' => \App\Enums\DataClassification::cases(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'layer_name' => 'required|string|max:100|unique:gis_layers',
            'layer_type' => 'required|in:vector,raster,wms,wfs',
            'description' => 'nullable|string',
            'dataset_id' => 'nullable|exists:datasets,id',
            'classification' => 'required|in:' . implode(',', array_column(\App\Enums\DataClassification::cases(), 'value')),
            'geometry_type' => 'nullable|string|max:50',
            'srid' => 'nullable|integer',
            'style_name' => 'nullable|string|max:100',
            'min_zoom' => 'nullable|integer|min:0|max:22',
            'max_zoom' => 'nullable|integer|min:0|max:22',
            'is_active' => 'boolean',
            'is_queryable' => 'boolean',
        ], [
            'name.required' => 'Le nom est obligatoire.',
            'name.max' => 'Le nom ne doit pas dépasser 255 caractères.',
            'layer_name.required' => 'Le nom technique est obligatoire.',
            'layer_name.max' => 'Le nom technique ne doit pas dépasser 100 caractères.',
            'layer_name.unique' => 'Ce nom technique est déjà utilisé.',
            'layer_type.required' => 'Le type de couche est obligatoire.',
            'layer_type.in' => 'Le type de couche est invalide.',
            'dataset_id.exists' => 'Le dataset sélectionné est invalide.',
            'classification.required' => 'La classification est obligatoire.',
            'classification.in' => 'La classification est invalide.',
            'geometry_type.max' => 'Le type de géométrie ne doit pas dépasser 50 caractères.',
            'srid.integer' => 'Le SRID doit être un entier.',
            'style_name.max' => 'Le style ne doit pas dépasser 100 caractères.',
            'min_zoom.integer' => 'Le zoom min doit être un entier.',
            'min_zoom.min' => 'Le zoom min est invalide.',
            'min_zoom.max' => 'Le zoom min est invalide.',
            'max_zoom.integer' => 'Le zoom max doit être un entier.',
            'max_zoom.min' => 'Le zoom max est invalide.',
            'max_zoom.max' => 'Le zoom max est invalide.',
            'is_active.boolean' => 'Le statut actif doit être un booléen.',
            'is_queryable.boolean' => 'Le statut interrogeable doit être un booléen.',
        ]);

        $validated['classification'] = \App\Enums\DataClassification::from($validated['classification']);

        $layer = GisLayer::create($validated);

        return redirect()
            ->route('admin.gis-layers.show', $layer)
            ->with('success', 'Couche SIG créée avec succès.');
    }

    public function show(GisLayer $gisLayer): View
    {
        $gisLayer->load(['dataset']);

        // Récupérer les informations GeoServer si disponibles
        $geoServerInfo = null;
        if ($gisLayer->is_active && $gisLayer->geoserver_published) {
            try {
                $geoServerInfo = $this->geoServer->getLayerInfo($gisLayer->layer_name);
            } catch (\Exception $e) {
                // Ignorer les erreurs GeoServer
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
            'layerTypes' => ['vector', 'raster', 'wms', 'wfs'],
            'classifications' => \App\Enums\DataClassification::cases(),
        ]);
    }

    public function update(Request $request, GisLayer $gisLayer): RedirectResponse
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'layer_name' => 'required|string|max:100|unique:gis_layers,layer_name,' . $gisLayer->id,
            'layer_type' => 'required|in:vector,raster,wms,wfs',
            'description' => 'nullable|string',
            'dataset_id' => 'nullable|exists:datasets,id',
            'classification' => 'required|in:' . implode(',', array_column(\App\Enums\DataClassification::cases(), 'value')),
            'geometry_type' => 'nullable|string|max:50',
            'srid' => 'nullable|integer',
            'style_name' => 'nullable|string|max:100',
            'min_zoom' => 'nullable|integer|min:0|max:22',
            'max_zoom' => 'nullable|integer|min:0|max:22',
            'is_active' => 'boolean',
            'is_queryable' => 'boolean',
        ], [
            'name.required' => 'Le nom est obligatoire.',
            'name.max' => 'Le nom ne doit pas dépasser 255 caractères.',
            'layer_name.required' => 'Le nom technique est obligatoire.',
            'layer_name.max' => 'Le nom technique ne doit pas dépasser 100 caractères.',
            'layer_name.unique' => 'Ce nom technique est déjà utilisé.',
            'layer_type.required' => 'Le type de couche est obligatoire.',
            'layer_type.in' => 'Le type de couche est invalide.',
            'dataset_id.exists' => 'Le dataset sélectionné est invalide.',
            'classification.required' => 'La classification est obligatoire.',
            'classification.in' => 'La classification est invalide.',
            'geometry_type.max' => 'Le type de géométrie ne doit pas dépasser 50 caractères.',
            'srid.integer' => 'Le SRID doit être un entier.',
            'style_name.max' => 'Le style ne doit pas dépasser 100 caractères.',
            'min_zoom.integer' => 'Le zoom min doit être un entier.',
            'min_zoom.min' => 'Le zoom min est invalide.',
            'min_zoom.max' => 'Le zoom min est invalide.',
            'max_zoom.integer' => 'Le zoom max doit être un entier.',
            'max_zoom.min' => 'Le zoom max est invalide.',
            'max_zoom.max' => 'Le zoom max est invalide.',
            'is_active.boolean' => 'Le statut actif doit être un booléen.',
            'is_queryable.boolean' => 'Le statut interrogeable doit être un booléen.',
        ]);

        $validated['classification'] = \App\Enums\DataClassification::from($validated['classification']);

        $gisLayer->update($validated);

        return redirect()
            ->route('admin.gis-layers.show', $gisLayer)
            ->with('success', 'Couche SIG mise à jour avec succès.');
    }

    public function destroy(GisLayer $gisLayer): RedirectResponse
    {
        // Supprimer de GeoServer si publiée
        if ($gisLayer->geoserver_published) {
            try {
                $this->geoServer->deleteLayer($gisLayer->layer_name);
            } catch (\Exception $e) {
                // Log l'erreur mais continuer
                logger()->warning("Erreur suppression GeoServer: {$e->getMessage()}");
            }
        }

        $gisLayer->delete();

        return redirect()
            ->route('admin.gis-layers.index')
            ->with('success', 'Couche SIG supprimée avec succès.');
    }

    public function sync(GisLayer $gisLayer): RedirectResponse
    {
        $this->authorize('sync', $gisLayer);

        try {
            $this->geoServer->publishLayer($gisLayer);

            $gisLayer->update([
                'geoserver_published' => true,
                'geoserver_synced_at' => now(),
            ]);

            return back()->with('success', 'Couche synchronisée avec GeoServer.');
        } catch (\Exception $e) {
            return back()->with('error', "Erreur de synchronisation: {$e->getMessage()}");
        }
    }

    public function toggle(GisLayer $gisLayer): RedirectResponse
    {
        $this->authorize('update', $gisLayer);

        $gisLayer->update([
            'is_active' => !$gisLayer->is_active,
        ]);

        $status = $gisLayer->is_active ? 'activée' : 'désactivée';

        return back()->with('success', "Couche {$status}.");
    }
}
