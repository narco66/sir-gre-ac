<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Resources\GisLayerResource;
use App\Models\GisLayer;
use App\Services\GeoServerService;
use App\Services\GisZoomSourceResolver;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class GisLayerController extends Controller
{
    public function __construct(
        protected GeoServerService $geoServer,
        protected GisZoomSourceResolver $zoomSourceResolver
    ) {}

    public function index(Request $request): AnonymousResourceCollection
    {
        $query = GisLayer::with(['dataset'])
            ->active();

        if ($request->filled('layer_type')) {
            $query->whereRaw("metadata->>'layer_type' = ?", [$request->layer_type]);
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
        $defaultCount = (int) config('geoserver.performance.wfs_default_page_size', 100);
        $maxCount = (int) config('geoserver.performance.wfs_max_page_size', 1000);

        $requestedStartIndex = max(request()->integer('start_index', 0), 0);
        $requestedCount = request()->integer('count', $defaultCount);
        $count = max(1, min($requestedCount, $maxCount));

        $wfsGetFeatureUrl = null;
        if ($gisLayer->wfs_enabled) {
            $query = http_build_query([
                'service' => 'WFS',
                'version' => '2.0.0',
                'request' => 'GetFeature',
                'typeNames' => $gisLayer->full_layer_name,
                'outputFormat' => 'application/json',
                'startIndex' => $requestedStartIndex,
                'count' => $count,
            ]);
            $wfsGetFeatureUrl = "{$wfsUrl}?{$query}";
        }

        return response()->json([
            'layer' => [
                'id' => $gisLayer->id,
                'name' => $gisLayer->name,
                'layer_name' => $gisLayer->layer_name,
            ],
            'wms' => [
                'url' => $wmsUrl,
                'layer' => $gisLayer->full_layer_name,
                'format' => 'image/png',
                'version' => '1.1.1',
            ],
            'wfs' => $gisLayer->wfs_enabled ? [
                'url' => $wfsUrl,
                'typeName' => $gisLayer->full_layer_name,
                'outputFormat' => 'application/json',
                'version' => '2.0.0',
                'pagination' => [
                    'start_index' => $requestedStartIndex,
                    'count' => $count,
                    'default_count' => $defaultCount,
                    'max_count' => $maxCount,
                ],
                'get_feature_url' => $wfsGetFeatureUrl,
            ] : null,
            'preview_url' => $this->geoServer->getLayerPreviewUrl($gisLayer),
        ]);
    }

    public function zoomSource(GisLayer $gisLayer, Request $request): JsonResponse
    {
        $this->authorize('view', $gisLayer);

        $zoom = max(0, min($request->integer('zoom', 0), 22));
        $resolved = $this->zoomSourceResolver->resolve($gisLayer, $zoom);

        return response()->json([
            'data' => [
                'layer' => [
                    'id' => $gisLayer->id,
                    'code' => $gisLayer->code,
                    'name' => $gisLayer->name,
                ],
                ...$resolved,
            ],
        ]);
    }
}
