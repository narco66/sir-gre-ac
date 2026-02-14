<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\GisLayer;
use App\Services\GisZoomSourceResolver;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;

class LayerCatalogController extends Controller
{
    public function __construct(
        private readonly GisZoomSourceResolver $zoomSourceResolver
    ) {}

    public function index(Request $request): View
    {
        abort_unless(auth()->user()?->can('gis_layers.view_any'), 403);

        $query = GisLayer::query()->with('dataset')->where('status', 'active');

        if ($request->filled('q')) {
            $term = (string) $request->string('q');
            $query->where(function ($builder) use ($term) {
                $builder->where('name', 'like', "%{$term}%")
                    ->orWhere('code', 'like', "%{$term}%")
                    ->orWhere('geoserver_layer_name', 'like', "%{$term}%");
            });
        }

        $layers = $query
            ->orderBy('display_order')
            ->orderBy('name')
            ->paginate(30)
            ->withQueryString();

        return view('admin.layers.index', [
            'layers' => $layers,
        ]);
    }

    public function zoomSwitch(Request $request): View
    {
        abort_unless(auth()->user()?->can('gis_layers.view_any'), 403);

        $layers = GisLayer::query()
            ->where('status', 'active')
            ->orderBy('display_order')
            ->orderBy('name')
            ->get();

        $selectedLayer = $layers->firstWhere('id', $request->integer('layer_id')) ?? $layers->first();

        $zoomLevels = [4, 7, 10, 13];
        $resolvedByZoom = [];
        if ($selectedLayer) {
            foreach ($zoomLevels as $zoom) {
                $resolvedByZoom[$zoom] = $this->zoomSourceResolver->resolve($selectedLayer, $zoom);
            }
        }

        return view('admin.layers.zoom-switch', [
            'layers' => $layers,
            'selectedLayer' => $selectedLayer,
            'zoomLevels' => $zoomLevels,
            'resolvedByZoom' => $resolvedByZoom,
        ]);
    }
}
