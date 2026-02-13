<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Resources\GisLayerResource;
use App\Models\GisLayer;
use App\Services\GeoServerService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class GisLayerController extends Controller
{
    public function __construct(
        protected GeoServerService $geoServer
    ) {}

    public function index(Request $request): AnonymousResourceCollection
    {
        $query = GisLayer::with(['dataset'])
            ->where('is_active', true);

        if ($request->filled('layer_type')) {
            $query->where('layer_type', $request->layer_type);
        }

        if ($request->filled('classification')) {
            $query->where('classification', $request->classification);
        }

        $layers = $query->orderBy('name')->get();

        return GisLayerResource::collection($layers);
    }

    public function show(GisLayer $gisLayer): GisLayerResource
    {
        $this->authorize('view', $gisLayer);

        $gisLayer->load(['dataset']);

        return new GisLayerResource($gisLayer);
    }

    public function capabilities(GisLayer $gisLayer): JsonResponse
    {
        $this->authorize('view', $gisLayer);

        $wmsUrl = config('geoserver.url') . '/' . config('geoserver.workspace') . '/wms';
        $wfsUrl = config('geoserver.url') . '/' . config('geoserver.workspace') . '/wfs';

        return response()->json([
            'layer' => [
                'id' => $gisLayer->id,
                'name' => $gisLayer->name,
                'layer_name' => $gisLayer->layer_name,
            ],
            'wms' => [
                'url' => $wmsUrl,
                'layer' => config('geoserver.workspace') . ':' . $gisLayer->layer_name,
                'format' => 'image/png',
                'version' => '1.1.1',
            ],
            'wfs' => $gisLayer->layer_type === 'vector' ? [
                'url' => $wfsUrl,
                'typeName' => config('geoserver.workspace') . ':' . $gisLayer->layer_name,
                'outputFormat' => 'application/json',
                'version' => '2.0.0',
            ] : null,
            'preview_url' => $this->geoServer->getLayerPreviewUrl($gisLayer),
        ]);
    }
}
