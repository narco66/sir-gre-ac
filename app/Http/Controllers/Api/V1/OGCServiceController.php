<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Services\OGCService;
use Illuminate\Http\JsonResponse;

class OGCServiceController extends Controller
{
    public function __construct(
        private readonly OGCService $ogcService
    ) {}

    public function index(): JsonResponse
    {
        abort_unless(auth()->user()?->can('gis_layers.view_any'), 403);

        return response()->json([
            'data' => $this->ogcService->endpoints(),
        ]);
    }

    public function health(): JsonResponse
    {
        abort_unless(auth()->user()?->can('gis_layers.sync'), 403);

        $health = $this->ogcService->systemHealthcheck();

        return response()->json([
            'data' => $health,
        ], $health['status'] === 'ok' ? 200 : 503);
    }

    public function capabilities(string $service): JsonResponse
    {
        abort_unless(auth()->user()?->can('gis_layers.view_any'), 403);

        $result = $this->ogcService->getCapabilities($service);

        return response()->json([
            'data' => $result,
        ], ($result['ok'] ?? false) ? 200 : 422);
    }
}
