<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Resources\StationResource;
use App\Http\Resources\MeasurementResource;
use App\Models\Station;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class StationController extends Controller
{
    public function __construct()
    {
        $this->authorizeResource(Station::class, 'station');
    }

    public function index(Request $request): AnonymousResourceCollection
    {
        $query = Station::with(['country', 'basin', 'institution'])
            ->withCount('measurements');

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('name', 'ilike', "%{$search}%")
                  ->orWhere('code', 'ilike', "%{$search}%");
            });
        }

        if ($request->filled('type')) {
            $query->where('type', $request->type);
        }

        if ($request->filled('country_id')) {
            $query->where('country_id', $request->country_id);
        }

        if ($request->filled('basin_id')) {
            $query->where('basin_id', $request->basin_id);
        }

        if ($request->boolean('active_only')) {
            $query->where('status', 'active');
        }

        if ($request->filled('bbox')) {
            $bbox = explode(',', $request->bbox);
            if (count($bbox) === 4) {
                $query->whereBetween('longitude', [$bbox[0], $bbox[2]])
                      ->whereBetween('latitude', [$bbox[1], $bbox[3]]);
            }
        }

        $stations = $query->orderBy('name')
            ->paginate($request->per_page ?? 50);

        return StationResource::collection($stations);
    }

    public function store(Request $request): StationResource
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'code' => 'required|string|max:50|unique:stations',
            'type' => 'required|in:hydrometric,pluviometric,quality,piezometric,meteorological,limnimetric,multi',
            'description' => 'nullable|string',
            'latitude' => 'required|numeric|between:-90,90',
            'longitude' => 'required|numeric|between:-180,180',
            'altitude' => 'nullable|numeric',
            'country_id' => 'required|exists:countries,id',
            'basin_id' => 'nullable|exists:basins,id',
            'institution_id' => 'required|exists:institutions,id',
            'is_active' => 'boolean',
        ]);

        if (array_key_exists('is_active', $validated)) {
            $validated['status'] = $validated['is_active'] ? 'active' : 'inactive';
            unset($validated['is_active']);
        }

        $station = Station::create($validated);
        $station->load(['country', 'basin', 'institution']);

        return new StationResource($station);
    }

    public function show(Station $station): StationResource
    {
        $station->load(['country', 'basin', 'institution']);
        $station->loadCount('measurements');

        return new StationResource($station);
    }

    public function update(Request $request, Station $station): StationResource
    {
        $validated = $request->validate([
            'name' => 'sometimes|required|string|max:255',
            'code' => 'sometimes|required|string|max:50|unique:stations,code,' . $station->id,
            'type' => 'sometimes|required|in:hydrometric,pluviometric,quality,piezometric,meteorological,limnimetric,multi',
            'description' => 'nullable|string',
            'latitude' => 'sometimes|required|numeric|between:-90,90',
            'longitude' => 'sometimes|required|numeric|between:-180,180',
            'altitude' => 'nullable|numeric',
            'country_id' => 'sometimes|required|exists:countries,id',
            'basin_id' => 'nullable|exists:basins,id',
            'institution_id' => 'sometimes|required|exists:institutions,id',
            'is_active' => 'boolean',
        ]);

        if (array_key_exists('is_active', $validated)) {
            $validated['status'] = $validated['is_active'] ? 'active' : 'inactive';
            unset($validated['is_active']);
        }

        $station->update($validated);
        $station->load(['country', 'basin', 'institution']);

        return new StationResource($station);
    }

    public function destroy(Station $station): JsonResponse
    {
        $station->delete();

        return response()->json(null, 204);
    }

    public function measurements(Station $station, Request $request): AnonymousResourceCollection
    {
        $this->authorize('view', $station);

        $query = $station->measurements()
            ->with(['parameter', 'unit', 'dataset']);

        if ($request->filled('parameter_id')) {
            $query->where('parameter_id', $request->parameter_id);
        }

        if ($request->filled('from')) {
            $query->where('measured_at', '>=', $request->from);
        }

        if ($request->filled('to')) {
            $query->where('measured_at', '<=', $request->to);
        }

        $measurements = $query->latest('measured_at')
            ->paginate($request->per_page ?? 100);

        return MeasurementResource::collection($measurements);
    }

    public function geojson(Request $request): JsonResponse
    {
        $query = Station::query();

        if ($request->boolean('active_only')) {
            $query->where('status', 'active');
        }

        if ($request->filled('type')) {
            $query->where('type', $request->type);
        }

        $stations = $query->whereNotNull('latitude')
            ->whereNotNull('longitude')
            ->get();

        $features = $stations->map(function ($station) {
            return [
                'type' => 'Feature',
                'id' => $station->id,
                'geometry' => [
                    'type' => 'Point',
                    'coordinates' => [$station->longitude, $station->latitude],
                ],
                'properties' => [
                    'id' => $station->id,
                    'name' => $station->name,
                    'code' => $station->code,
                    'type' => $station->type?->value ?? (string) $station->type,
                    'is_active' => $station->is_active,
                    'altitude' => $station->altitude,
                ],
            ];
        });

        return response()->json([
            'type' => 'FeatureCollection',
            'features' => $features,
        ]);
    }
}
