<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Resources\LayerCatalogResource;
use App\Models\GisLayer;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class LayerCatalogController extends Controller
{
    public function index(Request $request): AnonymousResourceCollection
    {
        abort_unless(auth()->user()?->can('gis_layers.view_any'), 403);

        $query = GisLayer::query()
            ->with('dataset')
            ->where('status', 'active');

        if ($request->filled('category')) {
            $query->where('category', (string) $request->string('category'));
        }

        if ($request->filled('workspace')) {
            $query->where('geoserver_workspace', (string) $request->string('workspace'));
        }

        if ($request->boolean('wms_only')) {
            $query->where('wms_enabled', true);
        }

        if ($request->boolean('wfs_only')) {
            $query->where('wfs_enabled', true);
        }

        $layers = $query
            ->orderBy('display_order')
            ->orderBy('name')
            ->paginate((int) min($request->integer('per_page', 50), 100));

        return LayerCatalogResource::collection($layers);
    }
}
