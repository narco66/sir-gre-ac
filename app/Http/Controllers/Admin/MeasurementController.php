<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Dataset;
use App\Models\Measurement;
use App\Models\Parameter;
use App\Models\Station;
use App\Models\Unit;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;

class MeasurementController extends Controller
{
    public function __construct()
    {
        $this->authorizeResource(Measurement::class, 'measurement');
    }

    public function index(Request $request): View
    {
        $query = Measurement::with(['station', 'dataset', 'parameter', 'unit'])
            ->latest('measured_at');

        if ($request->filled('search')) {
            $search = $request->search;
            $query->whereHas('station', fn($q) => $q->where('name', 'ilike', "%{$search}%"));
        }

        if ($request->filled('station_id')) {
            $query->where('station_id', $request->station_id);
        }

        if ($request->filled('dataset_id')) {
            $query->where('dataset_id', $request->dataset_id);
        }

        if ($request->filled('parameter_id')) {
            $query->where('parameter_id', $request->parameter_id);
        }

        if ($request->filled('validation_status')) {
            $query->where('validation_status', $request->validation_status);
        }

        if ($request->filled('date_from')) {
            $query->whereDate('measured_at', '>=', $request->date_from);
        }

        if ($request->filled('date_to')) {
            $query->whereDate('measured_at', '<=', $request->date_to);
        }

        $measurements = $query->paginate(50)->withQueryString();

        return view('admin.measurements.index', [
            'measurements' => $measurements,
            'stations' => Station::active()->orderBy('name')->get(),
            'datasets' => Dataset::orderBy('title')->get(),
            'parameters' => Parameter::orderBy('name')->get(),
        ]);
    }

    public function create(Request $request): View
    {
        return view('admin.measurements.create', [
            'stations' => Station::active()->orderBy('name')->get(),
            'datasets' => Dataset::orderBy('title')->get(),
            'parameters' => Parameter::orderBy('name')->get(),
            'units' => Unit::orderBy('name')->get(),
            'selectedStation' => $request->station_id ? Station::find($request->station_id) : null,
            'selectedDataset' => $request->dataset_id ? Dataset::find($request->dataset_id) : null,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'station_id' => 'required|exists:stations,id',
            'dataset_id' => 'required|exists:datasets,id',
            'parameter_id' => 'required|exists:parameters,id',
            'unit_id' => 'required|exists:units,id',
            'measured_at' => 'required|date',
            'value' => 'required|numeric',
            'quality_flag' => 'nullable|string|max:10',
            'remarks' => 'nullable|string|max:500',
        ], [
            'station_id.required' => 'La station est obligatoire.',
            'station_id.exists' => 'La station sélectionnée est invalide.',
            'dataset_id.required' => 'Le dataset est obligatoire.',
            'dataset_id.exists' => 'Le dataset sélectionné est invalide.',
            'parameter_id.required' => 'Le paramètre est obligatoire.',
            'parameter_id.exists' => 'Le paramètre sélectionné est invalide.',
            'unit_id.required' => 'L’unité est obligatoire.',
            'unit_id.exists' => 'L’unité sélectionnée est invalide.',
            'measured_at.required' => 'La date/heure de mesure est obligatoire.',
            'measured_at.date' => 'La date/heure de mesure est invalide.',
            'value.required' => 'La valeur mesurée est obligatoire.',
            'value.numeric' => 'La valeur mesurée doit être un nombre.',
            'quality_flag.string' => 'Le champ qualité doit être du texte.',
            'quality_flag.max' => 'Le champ qualité ne doit pas dépasser 10 caractères.',
            'remarks.string' => 'Les remarques doivent être du texte.',
            'remarks.max' => 'Les remarques ne doivent pas dépasser 500 caractères.',
        ]);

        $validated['validation_status'] = 'draft';

        $measurement = Measurement::create($validated);

        return redirect()
            ->route('admin.measurements.show', $measurement)
            ->with('success', 'Mesure créée avec succès.');
    }

    public function show(Measurement $measurement): View
    {
        $measurement->load(['station', 'dataset', 'parameter', 'unit']);

        return view('admin.measurements.show', [
            'measurement' => $measurement,
        ]);
    }

    public function edit(Measurement $measurement): View
    {
        return view('admin.measurements.edit', [
            'measurement' => $measurement,
            'stations' => Station::active()->orderBy('name')->get(),
            'datasets' => Dataset::orderBy('title')->get(),
            'parameters' => Parameter::orderBy('name')->get(),
            'units' => Unit::orderBy('name')->get(),
        ]);
    }

    public function update(Request $request, Measurement $measurement): RedirectResponse
    {
        $validated = $request->validate([
            'station_id' => 'required|exists:stations,id',
            'dataset_id' => 'required|exists:datasets,id',
            'parameter_id' => 'required|exists:parameters,id',
            'unit_id' => 'required|exists:units,id',
            'measured_at' => 'required|date',
            'value' => 'required|numeric',
            'quality_flag' => 'nullable|string|max:10',
            'remarks' => 'nullable|string|max:500',
        ], [
            'station_id.required' => 'La station est obligatoire.',
            'station_id.exists' => 'La station sélectionnée est invalide.',
            'dataset_id.required' => 'Le dataset est obligatoire.',
            'dataset_id.exists' => 'Le dataset sélectionné est invalide.',
            'parameter_id.required' => 'Le paramètre est obligatoire.',
            'parameter_id.exists' => 'Le paramètre sélectionné est invalide.',
            'unit_id.required' => 'L’unité est obligatoire.',
            'unit_id.exists' => 'L’unité sélectionnée est invalide.',
            'measured_at.required' => 'La date/heure de mesure est obligatoire.',
            'measured_at.date' => 'La date/heure de mesure est invalide.',
            'value.required' => 'La valeur mesurée est obligatoire.',
            'value.numeric' => 'La valeur mesurée doit être un nombre.',
            'quality_flag.string' => 'Le champ qualité doit être du texte.',
            'quality_flag.max' => 'Le champ qualité ne doit pas dépasser 10 caractères.',
            'remarks.string' => 'Les remarques doivent être du texte.',
            'remarks.max' => 'Les remarques ne doivent pas dépasser 500 caractères.',
        ]);

        $measurement->update($validated);

        return redirect()
            ->route('admin.measurements.show', $measurement)
            ->with('success', 'Mesure mise à jour avec succès.');
    }

    public function destroy(Measurement $measurement): RedirectResponse
    {
        $measurement->delete();

        return redirect()
            ->route('admin.measurements.index')
            ->with('success', 'Mesure supprimée avec succès.');
    }

    public function validateMeasurement(Request $request, Measurement $measurement): RedirectResponse
    {
        $this->authorize('validate', $measurement);

        $measurement->update([
            'validation_status' => 'validated',
            'validated_at' => now(),
            'validated_by' => auth()->id(),
        ]);

        return back()->with('success', 'Mesure validée avec succès.');
    }

    public function reject(Request $request, Measurement $measurement): RedirectResponse
    {
        $this->authorize('validate', $measurement);

        $request->validate([
            'rejection_reason' => 'required|string|max:500',
        ], [
            'rejection_reason.required' => 'Veuillez indiquer la raison du rejet.',
            'rejection_reason.string' => 'La raison du rejet doit être du texte.',
            'rejection_reason.max' => 'La raison du rejet ne doit pas dépasser 500 caractères.',
        ]);

        $measurement->update([
            'validation_status' => 'rejected',
            'remarks' => $request->rejection_reason,
        ]);

        return back()->with('success', 'Mesure rejetée.');
    }
}
