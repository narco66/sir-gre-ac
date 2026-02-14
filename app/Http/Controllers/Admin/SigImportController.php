<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Country;
use App\Models\SigImport;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SigImportController extends Controller
{
    public function index(): View
    {
        abort_unless(auth()->user()?->can('imports.view_any'), 403);

        $imports = SigImport::query()
            ->with('country')
            ->latest()
            ->paginate(20);

        return view('admin.sig-imports.index', [
            'imports' => $imports,
        ]);
    }

    public function create(): View
    {
        abort_unless(auth()->user()?->can('imports.create'), 403);

        return view('admin.sig-imports.create', [
            'countries' => Country::query()->ceeacMembers()->active()->orderBy('name')->get(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        abort_unless(auth()->user()?->can('imports.create'), 403);

        $validated = $request->validate([
            'country_id' => 'nullable|exists:countries,id',
            'source_name' => 'required|string|max:255',
            'data_type' => 'required|string|max:50',
            'collected_at' => 'nullable|date',
            'dataset_file' => 'required|file|mimes:zip,geojson,json,gpkg,csv,txt|max:20480',
            'notes' => 'nullable|string|max:5000',
        ]);

        $path = $request->file('dataset_file')->store('sig-imports', 'local');

        SigImport::create([
            'country_id' => $validated['country_id'] ?? null,
            'source_name' => $validated['source_name'],
            'data_type' => $validated['data_type'],
            'collected_at' => $validated['collected_at'] ?? null,
            'file_path' => $path,
            'status' => 'uploaded',
            'notes' => $validated['notes'] ?? null,
            'metadata' => [
                'original_name' => $request->file('dataset_file')->getClientOriginalName(),
                'size' => $request->file('dataset_file')->getSize(),
                'mime' => $request->file('dataset_file')->getClientMimeType(),
                'pipeline' => 'postgis_option_a',
            ],
        ]);

        return redirect()
            ->route('admin.sig-imports.index')
            ->with('success', 'Import SIG enregistre. Prochaine etape: ingestion PostGIS et publication GeoServer.');
    }
}
