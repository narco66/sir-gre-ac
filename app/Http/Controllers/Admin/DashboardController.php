<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Dataset;
use App\Models\ImportBatch;
use App\Models\Measurement;
use App\Models\Station;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

/**
 * Contrôleur du tableau de bord
 */
class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();

        // Statistiques globales
        $stats = [
            'datasets' => [
                'total' => Dataset::count(),
                'published' => Dataset::published()->count(),
                'pending' => Dataset::whereIn('status', ['proposed', 'in_review'])->count(),
            ],
            'stations' => [
                'total' => Station::count(),
                'active' => Station::active()->count(),
            ],
            'measurements' => [
                'total' => Measurement::count(),
                'this_month' => Measurement::whereMonth('measured_at', now()->month)
                    ->whereYear('measured_at', now()->year)
                    ->count(),
            ],
            'imports' => [
                'recent' => ImportBatch::where('created_at', '>=', now()->subDays(7))->count(),
                'failed' => ImportBatch::failed()->where('created_at', '>=', now()->subDays(7))->count(),
            ],
        ];

        // Imports récents
        $recentImports = ImportBatch::with(['dataset', 'triggeredBy'])
            ->orderByDesc('created_at')
            ->limit(5)
            ->get();

        // Datasets par pays
        $datasetsByCountry = Dataset::published()
            ->select('spatial_coverage')
            ->get()
            ->flatMap(fn($d) => $d->spatial_coverage ?? [])
            ->countBy()
            ->sortDesc()
            ->take(10);

        // Qualité moyenne des datasets
        $avgQuality = Dataset::published()
            ->whereNotNull('quality_score')
            ->avg('quality_score');

        return view('admin.dashboard', compact(
            'stats',
            'recentImports',
            'datasetsByCountry',
            'avgQuality'
        ));
    }
}
