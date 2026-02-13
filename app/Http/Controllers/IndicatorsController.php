<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class IndicatorsController extends Controller
{
    public function index()
    {
        return view('public.indicators');
    }

    public function data(Request $request)
    {
        $basin = $request->get('basin', 'all');
        $period = (int) $request->get('period', 2025);

        $baseLine = [68, 55, 62, 48, 58, 40];
        $baseBars = [52, 70, 88, 35];

        $basinBoost = match ($basin) {
            'Ogooue' => 6,
            'Sangha' => -4,
            'Logone' => 3,
            default => 0,
        };

        $periodBoost = match ($period) {
            2023 => -5,
            2024 => 0,
            2025 => 4,
            default => 0,
        };

        $line = array_map(fn ($v) => max(20, min(95, $v + $basinBoost + $periodBoost)), $baseLine);
        $bars = array_map(fn ($v) => max(15, min(95, $v + $basinBoost + $periodBoost)), $baseBars);

        return response()->json([
            'line' => $line,
            'bars' => $bars,
            'labels' => [
                'line' => ['2020', '2021', '2022', '2023', '2024', '2025'],
                'bars' => ['Disponibilite', 'Qualite', 'Couverture', 'Alertes'],
            ],
            'summary' => [
                'availability' => $bars[0],
                'quality' => $bars[1],
                'coverage' => $bars[2],
                'alerts' => $bars[3],
                'updated_at' => now()->format('d/m/Y'),
            ],
        ]);
    }
}
