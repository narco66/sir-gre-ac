<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\GisLayer;
use App\Models\GisStyle;
use App\Services\GeoServerService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class StyleBindingWizardController extends Controller
{
    public function __construct(
        private readonly GeoServerService $geoServerService
    ) {}

    public function index(Request $request): View
    {
        abort_unless(auth()->user()?->can('gis_layers.update'), 403);

        $layers = GisLayer::query()
            ->where('status', 'active')
            ->orderBy('name')
            ->get();

        $styles = GisStyle::query()
            ->where('is_active', true)
            ->orderBy('name')
            ->get();

        $selectedLayer = null;
        if ($request->filled('layer_id')) {
            $selectedLayer = GisLayer::find($request->integer('layer_id'));
        }

        return view('admin.styles.wizard', [
            'layers' => $layers,
            'styles' => $styles,
            'selectedLayer' => $selectedLayer,
            'selectedStyleId' => $request->integer('style_id') ?: null,
            'geoserverUrl' => rtrim((string) config('geoserver.url'), '/'),
            'workspace' => (string) config('geoserver.workspace'),
        ]);
    }

    public function apply(Request $request): RedirectResponse
    {
        abort_unless(auth()->user()?->can('gis_layers.update'), 403);

        $validated = $request->validate([
            'layer_id' => 'required|exists:gis_layers,id',
            'style_id' => 'required|exists:gis_styles,id',
            'is_default' => 'nullable|boolean',
            'publish_now' => 'nullable|boolean',
        ]);

        $layer = GisLayer::findOrFail((int) $validated['layer_id']);
        $style = GisStyle::findOrFail((int) $validated['style_id']);

        $isDefault = (bool) ($validated['is_default'] ?? true);
        if ($isDefault) {
            $layer->styles()->updateExistingPivot($layer->styles()->pluck('gis_styles.id')->all(), [
                'is_default' => false,
            ]);
        }

        $layer->styles()->syncWithoutDetaching([
            $style->id => ['is_default' => $isDefault],
        ]);

        $styleConfig = $layer->style_config ?? [];
        $styleConfig['default_style'] = $style->code;

        $layer->update([
            'style_config' => $styleConfig,
        ]);

        if ((bool) ($validated['publish_now'] ?? false) && auth()->user()?->can('gis_layers.sync')) {
            $this->geoServerService->ensureStyle($style);
            $this->geoServerService->publishLayer($layer);
        }

        return redirect()
            ->route('admin.gis-layers.show', $layer)
            ->with('success', "Style {$style->code} lie a la couche {$layer->name}.");
    }
}
