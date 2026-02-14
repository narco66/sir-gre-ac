<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Services\OGCService;
use Illuminate\Http\JsonResponse;
use Illuminate\Contracts\View\View;

class OGCServiceController extends Controller
{
    public function __construct(
        private readonly OGCService $ogcService
    ) {}

    public function index(): View
    {
        abort_unless(auth()->user()?->can('gis_layers.sync'), 403);

        $endpoints = $this->ogcService->endpoints();
        $health = $this->ogcService->systemHealthcheck();

        return view('admin.geoserver', [
            'endpoints' => $endpoints,
            'health' => $health,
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
}
