<?php

namespace App\Http\Controllers;

use App\Services\PublicData;
use Illuminate\Http\Request;

class CatalogueController extends Controller
{
    public function index(Request $request)
    {
        $datasets = PublicData::datasets();
        $query = trim((string) $request->query('q'));
        $theme = trim((string) $request->query('theme'));

        $filtered = array_filter($datasets, function (array $dataset) use ($query, $theme) {
            if ($query !== '') {
                $inTitle = stripos($dataset['title'], $query) !== false;
                $inSummary = stripos($dataset['summary'], $query) !== false;
                if (! $inTitle && ! $inSummary) {
                    return false;
                }
            }

            if ($theme !== '' && strcasecmp($dataset['theme'], $theme) !== 0) {
                return false;
            }

            return true;
        });

        $themes = collect($datasets)->pluck('theme')->unique()->sort()->values()->all();

        return view('public.catalogue.index', [
            'datasets' => array_values($filtered),
            'themes' => $themes,
            'query' => $query,
            'theme' => $theme,
        ]);
    }

    public function show(string $dataset)
    {
        $datasets = PublicData::datasets();
        $current = collect($datasets)->firstWhere('slug', $dataset);

        if (! $current) {
            abort(404);
        }

        return view('public.catalogue.show', [
            'dataset' => $current,
        ]);
    }
}
