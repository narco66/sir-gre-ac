<?php

namespace App\Http\Controllers;

use App\Models\ValidationWorkflow;
use App\Models\WorkflowTransition;
use App\Models\Dataset;
use App\Models\Station;
use App\Models\Measurement;
use App\Models\ImportBatch;
use App\Models\QualityResult;
use App\Enums\WorkflowState;
use App\Enums\ImportStatus;
use App\Models\Basin;
use App\Models\Country;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Schema;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(Request $request): View
    {
        $quickLinks = [
            ['label' => 'Datasets', 'route' => 'admin.datasets.index', 'desc' => 'Gouvernance des jeux de données'],
            ['label' => 'Stations', 'route' => 'admin.stations.index', 'desc' => 'Réseau d’observation'],
            ['label' => 'Mesures', 'route' => 'admin.measurements.index', 'desc' => 'Séries et validations'],
            ['label' => 'Imports', 'route' => 'admin.imports.index', 'desc' => 'Suivi des lots ETL'],
            ['label' => 'Qualité', 'route' => 'admin.referentiels.quality-rules', 'desc' => 'Règles et contrôles'],
            ['label' => 'Journal d’audit', 'route' => 'admin.audit.index', 'desc' => 'Traçabilité'],
        ];

        $period = $request->get('period', '30');
        $days = match ($period) {
            '7' => 7,
            '14' => 14,
            '30' => 30,
            '90' => 90,
            default => 30,
        };

        $requests = ValidationWorkflow::with(['dataset', 'submitter'])
            ->pending()
            ->where('updated_at', '>=', now()->subDays($days))
            ->orderByDesc('updated_at')
            ->limit(6)
            ->get();

        $validations = collect();
        if (Schema::hasTable('workflow_transitions')) {
            $validations = WorkflowTransition::with(['dataset', 'user'])
                ->where('transitioned_at', '>=', now()->subDays($days))
                ->orderByDesc('transitioned_at')
                ->limit(6)
                ->get();
        }

        $datasetTotal = Dataset::count();
        $datasetPublished = Dataset::published()->count();
        $datasetInReview = Dataset::whereIn('status', [
            WorkflowState::PROPOSED,
            WorkflowState::IN_REVIEW,
        ])->count();

        $stationsActive = Station::active()->count();
        $stationsWithCoords = Station::active()->withCoordinates()->count();
        $stationsMissingCoords = Station::active()
            ->where(function ($q) {
                $q->whereNull('longitude')->orWhereNull('latitude');
            })
            ->count();

        $measurementsRecent = Measurement::where('measured_at', '>=', now()->subDays($days))->count();
        $importsFailed = ImportBatch::where('status', ImportStatus::FAILED)
            ->where('created_at', '>=', now()->subDays($days))
            ->count();

        $qualityChecks = QualityResult::where('executed_at', '>=', now()->subDays($days))->count();
        $qualityIssues = QualityResult::failed()
            ->where('executed_at', '>=', now()->subDays($days))
            ->count();

        $staleDatasets = Dataset::whereNotNull('last_updated_at')
            ->where('last_updated_at', '<', now()->subDays(180))
            ->count();

        $kpis = [
            ['label' => 'Jeux de données', 'value' => $datasetTotal, 'meta' => "{$datasetPublished} publiés"],
            ['label' => 'En revue', 'value' => $datasetInReview, 'meta' => 'Workflow en cours'],
            ['label' => 'Stations actives', 'value' => $stationsActive, 'meta' => "{$stationsWithCoords} géolocalisées"],
            ['label' => "Mesures ({$days}j)", 'value' => $measurementsRecent, 'meta' => 'Observations récentes'],
        ];

        $alerts = [
            [
                'label' => 'Stations sans coordonnées',
                'value' => $stationsMissingCoords,
                'status' => $stationsMissingCoords > 0 ? 'warning' : 'ok',
            ],
            [
                'label' => 'Imports en échec',
                'value' => $importsFailed,
                'status' => $importsFailed > 0 ? 'warning' : 'ok',
            ],
            [
                'label' => 'Jeux de données à actualiser',
                'value' => $staleDatasets,
                'status' => $staleDatasets > 0 ? 'warning' : 'ok',
            ],
        ];

        $qualitySnapshot = [
            'checks' => $qualityChecks,
            'issues' => $qualityIssues,
            'rate' => $qualityChecks > 0 ? round((($qualityChecks - $qualityIssues) / $qualityChecks) * 100) : null,
        ];

        $networkSnapshot = [
            'with_coords' => $stationsWithCoords,
            'active' => $stationsActive,
            'coverage' => $stationsActive > 0 ? round(($stationsWithCoords / $stationsActive) * 100) : 0,
        ];

        $telemetryThresholdDays = 7;
        $cutoff = now()->subDays($telemetryThresholdDays);
        $lastMeasuredSubquery = "(select max(measurements.measured_at) from measurements where measurements.station_id = stations.id)";
        $delayedStations = Station::active()
            ->with(['country'])
            ->withMax('measurements as last_measured_at', 'measured_at')
            ->where(function ($q) use ($cutoff, $lastMeasuredSubquery) {
                $q->whereRaw("{$lastMeasuredSubquery} is null")
                  ->orWhereRaw("{$lastMeasuredSubquery} < ?", [$cutoff]);
            })
            ->orderByRaw("{$lastMeasuredSubquery} asc nulls first")
            ->limit(8)
            ->get();

        $basinCoverage = Basin::orderBy('name')
            ->withCount([
                'stations as stations_active_count' => fn($q) => $q->where('status', 'active'),
                'stations as stations_coords_count' => fn($q) => $q->where('status', 'active')
                    ->whereNotNull('longitude')->whereNotNull('latitude'),
            ])
            ->limit(6)
            ->get()
            ->map(function ($basin) {
                $coverage = $basin->stations_active_count > 0
                    ? round(($basin->stations_coords_count / $basin->stations_active_count) * 100)
                    : 0;
                return [
                    'label' => $basin->name,
                    'active' => $basin->stations_active_count,
                    'coords' => $basin->stations_coords_count,
                    'coverage' => $coverage,
                ];
            });

        $countryCoverage = Country::orderBy('name')
            ->withCount([
                'stations as stations_active_count' => fn($q) => $q->where('status', 'active'),
                'stations as stations_coords_count' => fn($q) => $q->where('status', 'active')
                    ->whereNotNull('longitude')->whereNotNull('latitude'),
            ])
            ->limit(6)
            ->get()
            ->map(function ($country) {
                $coverage = $country->stations_active_count > 0
                    ? round(($country->stations_coords_count / $country->stations_active_count) * 100)
                    : 0;
                return [
                    'label' => $country->name,
                    'active' => $country->stations_active_count,
                    'coords' => $country->stations_coords_count,
                    'coverage' => $coverage,
                ];
            });

        $miniMapStations = Station::active()
            ->with(['country'])
            ->withCoordinates()
            ->orderBy('name')
            ->limit(200)
            ->get()
            ->map(function ($station) {
                return [
                    'name' => $station->name,
                    'lat' => (float) $station->latitude,
                    'lng' => (float) $station->longitude,
                    'country' => $station->country?->name,
                ];
            });

        return view('internal.dashboard', compact(
            'quickLinks',
            'requests',
            'validations',
            'period',
            'kpis',
            'alerts',
            'qualitySnapshot',
            'networkSnapshot',
            'delayedStations',
            'telemetryThresholdDays',
            'basinCoverage',
            'countryCoverage',
            'miniMapStations'
        ));
    }
}
