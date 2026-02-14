<?php

namespace App\Http\Controllers\Admin;

use App\Enums\StationType;
use App\Http\Controllers\Controller;
use App\Http\Requests\StationRequest;
use App\Models\Basin;
use App\Models\Country;
use App\Models\Institution;
use App\Models\Station;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Symfony\Component\HttpFoundation\StreamedResponse;

/**
 * Contrôleur CRUD pour les Stations
 */
class StationController extends Controller
{
    public function __construct()
    {
        $this->authorizeResource(Station::class, 'station');
    }

    public function index(Request $request)
    {
        $query = Station::with(['country', 'basin', 'institution'])
            ->withCount('measurements');

        // Filtres
        if ($request->filled('type')) {
            $query->where('type', $request->type);
        }

        if ($request->filled('country_id')) {
            $query->where('country_id', $request->country_id);
        }

        if ($request->filled('basin_id')) {
            $query->where('basin_id', $request->basin_id);
        }

        if ($request->filled('institution_id')) {
            $query->where('institution_id', $request->institution_id);
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('coords_corrected')) {
            if ($request->coords_corrected === '1') {
                $query->whereNotNull('metadata->coords_swapped_at');
            } elseif ($request->coords_corrected === '0') {
                $query->whereNull('metadata->coords_swapped_at');
            }
        }

        if ($request->filled('search')) {
            $query->where(function ($q) use ($request) {
                $q->where('name', 'ILIKE', "%{$request->search}%")
                  ->orWhere('code', 'ILIKE', "%{$request->search}%");
            });
        }

        $mapStations = [];
        $stationsForMap = (clone $query)
            ->withCoordinates()
            ->orderBy('name')
            ->limit(500)
            ->get();

        foreach ($stationsForMap as $s) {
            $rawLat = (float) $s->latitude;
            $rawLng = (float) $s->longitude;
            $swapped = (abs($rawLat) > 90 && abs($rawLng) <= 90) || (abs($rawLng) > 180 && abs($rawLat) <= 90);

            if ($swapped) {
                $meta = $s->metadata ?? [];
                $meta['coords_swapped_at'] = now()->toDateTimeString();
                $meta['coords_swapped_from'] = ['lat' => $rawLat, 'lng' => $rawLng];

                $s->update([
                    'latitude' => $rawLng,
                    'longitude' => $rawLat,
                    'metadata' => $meta,
                ]);

                $s->logCustomAudit('swap_coordinates', [
                    'before' => ['lat' => $rawLat, 'lng' => $rawLng],
                    'after' => ['lat' => (float) $s->latitude, 'lng' => (float) $s->longitude],
                ]);
            }

            $mapStations[] = [
                'raw_lat' => $rawLat,
                'raw_lng' => $rawLng,
                'id' => $s->id,
                'name' => $s->name,
                'code' => $s->code,
                'type' => $s->type?->value ?? 'hydrometric',
                'lat' => (float) $s->latitude,
                'lng' => (float) $s->longitude,
                'country' => $s->country?->name,
                'basin' => $s->basin?->name,
                'swapped' => $swapped,
            ];
        }

        $stations = $query->orderBy('name')->paginate(25)->withQueryString();

        $countries = Country::ceeacMembers()->orderBy('name')->get();
        $basins = Basin::active()->orderBy('name')->get();
        $institutions = Institution::active()->orderBy('name')->get();
        $types = StationType::cases();

        return view('admin.stations.index', compact(
            'stations',
            'mapStations',
            'countries',
            'basins',
            'institutions',
            'types'
        ));
    }

    public function create()
    {
        $countries = Country::ceeacMembers()->orderBy('name')->get();
        $basins = Basin::active()->orderBy('name')->get();
        $institutions = Institution::active()->orderBy('name')->get();
        $types = StationType::cases();
        $datasets = \App\Models\Dataset::orderBy('title')->get();

        return view('admin.stations.create', compact('countries', 'basins', 'institutions', 'types', 'datasets'));
    }

    public function store(StationRequest $request)
    {
        $station = Station::create($request->validated());

        return redirect()
            ->route('admin.stations.show', ['station' => $station->id, 'created' => 1])
            ->with('success', 'Station créée avec succès.');
    }

    public function show(Station $station)
    {
        $station->load([
            'country',
            'adminUnit',
            'basin',
            'subBasin',
            'riverSegment',
            'institution',
        ]);

        // Dernières mesures
        $recentMeasurements = $station->getLatestMeasurements(20);

        // Statistiques
        $stats = [
            'total_measurements' => $station->measurements()->count(),
            'first_measurement' => $station->measurements()->min('measured_at'),
            'last_measurement' => $station->measurements()->max('measured_at'),
            'parameters_count' => $station->measurements()->distinct('parameter_id')->count(),
        ];

        return view('admin.stations.show', compact('station', 'recentMeasurements', 'stats'));
    }

    public function edit(Station $station)
    {
        $countries = Country::ceeacMembers()->orderBy('name')->get();
        $basins = Basin::active()->orderBy('name')->get();
        $institutions = Institution::active()->orderBy('name')->get();
        $types = StationType::cases();
        $datasets = \App\Models\Dataset::orderBy('title')->get();

        return view('admin.stations.edit', compact('station', 'countries', 'basins', 'institutions', 'types', 'datasets'));
    }

    public function update(StationRequest $request, Station $station)
    {
        $station->update($request->validated());

        return redirect()
            ->route('admin.stations.show', $station)
            ->with('success', 'Station mise à jour avec succès.');
    }

    public function destroy(Station $station)
    {
        $station->delete();

        return redirect()
            ->route('admin.stations.index')
            ->with('success', 'Station supprimée avec succès.');
    }

    /**
     * Export GeoJSON des stations
     */
    public function exportGeojson(Request $request)
    {
        $this->authorize('exportAny', Station::class);

        $stations = Station::with(['country', 'basin'])
            ->withCoordinates()
            ->get();

        $features = $stations->map(function ($station) {
            return [
                'type' => 'Feature',
                'geometry' => [
                    'type' => 'Point',
                    'coordinates' => [$station->longitude, $station->latitude],
                ],
                'properties' => [
                    'id' => $station->id,
                    'code' => $station->code,
                    'name' => $station->name,
                    'type' => $station->type->value,
                    'status' => $station->status,
                    'country' => $station->country?->name,
                    'basin' => $station->basin?->name,
                ],
            ];
        });

        $geojson = [
            'type' => 'FeatureCollection',
            'features' => $features->toArray(),
        ];

        return response()->json($geojson)
            ->header('Content-Disposition', 'attachment; filename="stations.geojson"');
    }

    public function fixCoordinates(Request $request): RedirectResponse
    {
        $this->authorize('updateAny', Station::class);

        $count = 0;
        $fixed = 0;

        Station::withCoordinates()->orderBy('id')->chunkById(200, function ($stations) use (&$count, &$fixed) {
            foreach ($stations as $station) {
                $count++;
                $lat = (float) $station->latitude;
                $lng = (float) $station->longitude;
                $swapped = (abs($lat) > 90 && abs($lng) <= 90) || (abs($lng) > 180 && abs($lat) <= 90);

                if (!$swapped) {
                    continue;
                }

                $meta = $station->metadata ?? [];
                $meta['coords_swapped_at'] = now()->toDateTimeString();
                $meta['coords_swapped_from'] = ['lat' => $lat, 'lng' => $lng];

                $station->update([
                    'latitude' => $lng,
                    'longitude' => $lat,
                    'metadata' => $meta,
                ]);

                $station->logCustomAudit('swap_coordinates', [
                    'before' => ['lat' => $lat, 'lng' => $lng],
                    'after' => ['lat' => (float) $station->latitude, 'lng' => (float) $station->longitude],
                ]);

                $fixed++;
            }
        });

        return back()->with('success', "Stations analysées: {$count}. Corrigées: {$fixed}.");
    }

    public function exportCorrected(Request $request): StreamedResponse
    {
        $this->authorize('exportAny', Station::class);

        $query = Station::whereNotNull('metadata->coords_swapped_at')
            ->orderBy('name');

        return response()->streamDownload(function () use ($query) {
            $output = fopen('php://output', 'w');
            fputcsv($output, ['ID', 'Code', 'Nom', 'Latitude', 'Longitude', 'Swap_at', 'Raw_lat', 'Raw_lng']);

            $query->chunk(500, function ($stations) use ($output) {
                foreach ($stations as $station) {
                    $meta = $station->metadata ?? [];
                    fputcsv($output, [
                        $station->id,
                        $station->code,
                        $station->name,
                        $station->latitude,
                        $station->longitude,
                        $meta['coords_swapped_at'] ?? '',
                        $meta['coords_swapped_from']['lat'] ?? '',
                        $meta['coords_swapped_from']['lng'] ?? '',
                    ]);
                }
            });

            fclose($output);
        }, 'stations-corrigees.csv', [
            'Content-Type' => 'text/csv',
        ]);
    }
}
