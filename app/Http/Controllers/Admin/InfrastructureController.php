<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Basin;
use App\Models\Country;
use App\Models\Infrastructure;
use App\Models\Institution;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;
use Symfony\Component\HttpFoundation\StreamedResponse;

class InfrastructureController extends Controller
{
    public function __construct()
    {
        $this->authorizeResource(Infrastructure::class, 'infrastructure');
    }

    public function index(Request $request): View
    {
        $query = Infrastructure::with(['country', 'basin', 'institution'])
            ->latest();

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

        $infrastructures = $query->paginate(20)->withQueryString();

        return view('admin.infrastructures.index', [
            'infrastructures' => $infrastructures,
            'countries' => Country::orderBy('name')->get(),
            'basins' => Basin::orderBy('name')->get(),
            'types' => config('sirgre.infrastructure_types', []),
        ]);
    }

    public function create(): View
    {
        return view('admin.infrastructures.create', [
            'countries' => Country::orderBy('name')->get(),
            'basins' => Basin::orderBy('name')->get(),
            'institutions' => Institution::orderBy('name')->get(),
            'types' => config('sirgre.infrastructure_types', []),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'code' => 'required|string|max:50|unique:infrastructures',
            'type' => 'required|string|max:50',
            'description' => 'nullable|string',
            'country_id' => 'required|exists:countries,id',
            'basin_id' => 'nullable|exists:basins,id',
            'institution_id' => 'nullable|exists:institutions,id',
            'latitude' => 'nullable|numeric|between:-90,90',
            'longitude' => 'nullable|numeric|between:-180,180',
            'capacity' => 'nullable|numeric|min:0',
            'construction_year' => 'nullable|integer|min:1800|max:' . date('Y'),
            'status' => 'nullable|string|max:50',
        ], [
            'name.required' => 'Le nom est obligatoire.',
            'name.max' => 'Le nom ne doit pas dépasser 255 caractères.',
            'code.required' => 'Le code est obligatoire.',
            'code.max' => 'Le code ne doit pas dépasser 50 caractères.',
            'code.unique' => 'Ce code est déjà utilisé.',
            'type.required' => 'Le type est obligatoire.',
            'type.max' => 'Le type ne doit pas dépasser 50 caractères.',
            'country_id.required' => 'Le pays est obligatoire.',
            'country_id.exists' => 'Le pays sélectionné est invalide.',
            'basin_id.exists' => 'Le bassin sélectionné est invalide.',
            'institution_id.exists' => 'L’institution sélectionnée est invalide.',
            'latitude.numeric' => 'La latitude doit être un nombre.',
            'latitude.between' => 'La latitude doit être entre -90 et 90.',
            'longitude.numeric' => 'La longitude doit être un nombre.',
            'longitude.between' => 'La longitude doit être entre -180 et 180.',
            'capacity.numeric' => 'La capacité doit être un nombre.',
            'capacity.min' => 'La capacité doit être positive.',
            'construction_year.integer' => 'L’année de construction doit être un entier.',
            'construction_year.min' => 'L’année de construction est invalide.',
            'construction_year.max' => 'L’année de construction est invalide.',
            'status.max' => 'Le statut ne doit pas dépasser 50 caractères.',
        ]);

        $infrastructure = Infrastructure::create($validated);

        return redirect()
            ->route('admin.infrastructures.show', $infrastructure)
            ->with('success', 'Infrastructure créée avec succès.');
    }

    public function show(Infrastructure $infrastructure): View
    {
        $infrastructure->load(['country', 'basin', 'institution']);

        return view('admin.infrastructures.show', [
            'infrastructure' => $infrastructure,
        ]);
    }

    public function edit(Infrastructure $infrastructure): View
    {
        return view('admin.infrastructures.edit', [
            'infrastructure' => $infrastructure,
            'countries' => Country::orderBy('name')->get(),
            'basins' => Basin::orderBy('name')->get(),
            'institutions' => Institution::orderBy('name')->get(),
            'types' => config('sirgre.infrastructure_types', []),
        ]);
    }

    public function update(Request $request, Infrastructure $infrastructure): RedirectResponse
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'code' => 'required|string|max:50|unique:infrastructures,code,' . $infrastructure->id,
            'type' => 'required|string|max:50',
            'description' => 'nullable|string',
            'country_id' => 'required|exists:countries,id',
            'basin_id' => 'nullable|exists:basins,id',
            'institution_id' => 'nullable|exists:institutions,id',
            'latitude' => 'nullable|numeric|between:-90,90',
            'longitude' => 'nullable|numeric|between:-180,180',
            'capacity' => 'nullable|numeric|min:0',
            'construction_year' => 'nullable|integer|min:1800|max:' . date('Y'),
            'status' => 'nullable|string|max:50',
        ], [
            'name.required' => 'Le nom est obligatoire.',
            'name.max' => 'Le nom ne doit pas dépasser 255 caractères.',
            'code.required' => 'Le code est obligatoire.',
            'code.max' => 'Le code ne doit pas dépasser 50 caractères.',
            'code.unique' => 'Ce code est déjà utilisé.',
            'type.required' => 'Le type est obligatoire.',
            'type.max' => 'Le type ne doit pas dépasser 50 caractères.',
            'country_id.required' => 'Le pays est obligatoire.',
            'country_id.exists' => 'Le pays sélectionné est invalide.',
            'basin_id.exists' => 'Le bassin sélectionné est invalide.',
            'institution_id.exists' => 'L’institution sélectionnée est invalide.',
            'latitude.numeric' => 'La latitude doit être un nombre.',
            'latitude.between' => 'La latitude doit être entre -90 et 90.',
            'longitude.numeric' => 'La longitude doit être un nombre.',
            'longitude.between' => 'La longitude doit être entre -180 et 180.',
            'capacity.numeric' => 'La capacité doit être un nombre.',
            'capacity.min' => 'La capacité doit être positive.',
            'construction_year.integer' => 'L’année de construction doit être un entier.',
            'construction_year.min' => 'L’année de construction est invalide.',
            'construction_year.max' => 'L’année de construction est invalide.',
            'status.max' => 'Le statut ne doit pas dépasser 50 caractères.',
        ]);

        $infrastructure->update($validated);

        return redirect()
            ->route('admin.infrastructures.show', $infrastructure)
            ->with('success', 'Infrastructure mise à jour avec succès.');
    }

    public function destroy(Infrastructure $infrastructure): RedirectResponse
    {
        $infrastructure->delete();

        return redirect()
            ->route('admin.infrastructures.index')
            ->with('success', 'Infrastructure supprimée avec succès.');
    }

    public function export(Infrastructure $infrastructure): StreamedResponse
    {
        $this->authorize('export', $infrastructure);

        $data = [
            'type' => 'Feature',
            'properties' => [
                'id' => $infrastructure->id,
                'name' => $infrastructure->name,
                'code' => $infrastructure->code,
                'type' => $infrastructure->type,
                'country' => $infrastructure->country?->name,
                'basin' => $infrastructure->basin?->name,
                'capacity' => $infrastructure->capacity,
                'construction_year' => $infrastructure->construction_year,
                'status' => $infrastructure->status,
            ],
            'geometry' => $infrastructure->latitude && $infrastructure->longitude ? [
                'type' => 'Point',
                'coordinates' => [$infrastructure->longitude, $infrastructure->latitude],
            ] : null,
        ];

        return response()->streamDownload(function () use ($data) {
            echo json_encode($data, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
        }, "infrastructure-{$infrastructure->code}.geojson", [
            'Content-Type' => 'application/geo+json',
        ]);
    }
}
