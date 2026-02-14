<?php

use App\Http\Controllers\Api\V1\AuthController;
use App\Http\Controllers\Api\V1\DatasetController;
use App\Http\Controllers\Api\V1\LayerCatalogController;
use App\Http\Controllers\Api\V1\OGCServiceController;
use App\Http\Controllers\Api\V1\StationController;
use App\Http\Controllers\Api\V1\MeasurementController;
use App\Http\Controllers\Api\V1\BasinController;
use App\Http\Controllers\Api\V1\CountryController;
use App\Http\Controllers\Api\V1\ParameterController;
use App\Http\Controllers\Api\V1\GisLayerController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes - SIR-GRE-AC v1
|--------------------------------------------------------------------------
*/

// Health check
Route::get('/health', function () {
    return response()->json([
        'status' => 'ok',
        'timestamp' => now()->toIso8601String(),
        'version' => 'v1',
    ]);
});

// API v1
Route::prefix('v1')->name('api.v1.')->group(function () {

    // Authentication
    Route::prefix('auth')->name('auth.')->group(function () {
        Route::post('login', [AuthController::class, 'login'])->name('login');
        Route::post('register', [AuthController::class, 'register'])->name('register');

        Route::middleware('auth:sanctum')->group(function () {
            Route::get('user', [AuthController::class, 'user'])->name('user');
            Route::post('logout', [AuthController::class, 'logout'])->name('logout');
            Route::post('refresh', [AuthController::class, 'refresh'])->name('refresh');
        });
    });

    // Public endpoints (read-only referentials)
    Route::get('countries', [CountryController::class, 'index'])->name('countries.index');
    Route::get('countries/{country}', [CountryController::class, 'show'])->name('countries.show');

    Route::get('basins', [BasinController::class, 'index'])->name('basins.index');
    Route::get('basins/{basin}', [BasinController::class, 'show'])->name('basins.show');

    Route::get('parameters', [ParameterController::class, 'index'])->name('parameters.index');
    Route::get('parameters/{parameter}', [ParameterController::class, 'show'])->name('parameters.show');

    // Protected endpoints
    Route::middleware(['auth:sanctum', 'throttle:api'])->group(function () {

        // Datasets
        Route::apiResource('datasets', DatasetController::class);
        Route::prefix('datasets/{dataset}')->name('datasets.')->group(function () {
            Route::get('measurements', [DatasetController::class, 'measurements'])->name('measurements');
            Route::get('stations', [DatasetController::class, 'stations'])->name('stations');
            Route::get('quality', [DatasetController::class, 'quality'])->name('quality');
            Route::post('submit', [DatasetController::class, 'submit'])->name('submit');
            Route::post('validate', [DatasetController::class, 'validateDataset'])->name('validate');
            Route::post('publish', [DatasetController::class, 'publish'])->name('publish');
        });

        // Stations
        Route::apiResource('stations', StationController::class);
        Route::get('stations/{station}/measurements', [StationController::class, 'measurements'])->name('stations.measurements');
        Route::get('stations-geojson', [StationController::class, 'geojson'])->name('stations.geojson');

        // Measurements
        Route::apiResource('measurements', MeasurementController::class);
        Route::post('measurements-bulk', [MeasurementController::class, 'bulkStore'])->name('measurements.bulk');
        Route::post('measurements/{measurement}/validate', [MeasurementController::class, 'validateMeasurement'])->name('measurements.validate');

        // GIS Layers
        Route::apiResource('gis-layers', GisLayerController::class)->only(['index', 'show']);
        Route::get('gis-layers/{gisLayer}/capabilities', [GisLayerController::class, 'capabilities'])->name('gis-layers.capabilities');
        Route::get('gis-layers/{gisLayer}/zoom-source', [GisLayerController::class, 'zoomSource'])->name('gis-layers.zoom-source');
        Route::get('layer-catalog', [LayerCatalogController::class, 'index'])->name('layer-catalog.index');
        Route::prefix('ogc')->name('ogc.')->group(function () {
            Route::get('services', [OGCServiceController::class, 'index'])->name('services');
            Route::get('health', [OGCServiceController::class, 'health'])->name('health');
            Route::get('capabilities/{service}', [OGCServiceController::class, 'capabilities'])->name('capabilities');
        });
    });
});
