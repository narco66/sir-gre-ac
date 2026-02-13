<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Enums\InstitutionType;
use App\Models\Country;
use App\Models\Institution;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;

class InstitutionController extends Controller
{
    public function index(Request $request): View
    {
        $query = Institution::withCount(['users', 'datasets'])
            ->with(['country'])
            ->latest();

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('name', 'ilike', "%{$search}%")
                  ->orWhere('short_name', 'ilike', "%{$search}%")
                  ->orWhere('code', 'ilike', "%{$search}%");
            });
        }

        if ($request->filled('type')) {
            $query->where('type', $request->type);
        }

        if ($request->filled('country_id')) {
            $query->where('country_id', $request->country_id);
        }

        $institutions = $query->paginate(20)->withQueryString();

        return view('admin.settings.institutions.index', [
            'institutions' => $institutions,
            'types' => InstitutionType::cases(),
            'countries' => Country::orderBy('name')->get(),
        ]);
    }

    public function create(): View
    {
        return view('admin.settings.institutions.create', [
            'types' => InstitutionType::cases(),
            'countries' => Country::orderBy('name')->get(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'short_name' => 'nullable|string|max:50',
            'code' => 'required|string|max:20|unique:institutions',
            'type' => 'required|in:' . implode(',', array_column(InstitutionType::cases(), 'value')),
            'country_id' => 'required|exists:countries,id',
            'description' => 'nullable|string',
            'address' => 'nullable|string|max:500',
            'phone' => 'nullable|string|max:50',
            'email' => 'nullable|email|max:255',
            'website' => 'nullable|url|max:255',
            'logo_url' => 'nullable|url|max:255',
            'is_active' => 'boolean',
        ], [
            'name.required' => 'Le nom est obligatoire.',
            'name.string' => 'Le nom doit être du texte.',
            'name.max' => 'Le nom ne doit pas dépasser 255 caractères.',
            'short_name.max' => 'Le nom court ne doit pas dépasser 50 caractères.',
            'code.required' => 'Le code est obligatoire.',
            'code.max' => 'Le code ne doit pas dépasser 20 caractères.',
            'code.unique' => 'Ce code est déjà utilisé.',
            'type.required' => 'Le type est obligatoire.',
            'type.in' => 'Le type sélectionné est invalide.',
            'country_id.required' => 'Le pays est obligatoire.',
            'country_id.exists' => 'Le pays sélectionné est invalide.',
            'email.email' => 'L’email est invalide.',
            'email.max' => 'L’email ne doit pas dépasser 255 caractères.',
            'website.url' => 'L’URL du site web est invalide.',
            'website.max' => 'L’URL du site web ne doit pas dépasser 255 caractères.',
            'logo_url.url' => 'L’URL du logo est invalide.',
            'logo_url.max' => 'L’URL du logo ne doit pas dépasser 255 caractères.',
            'address.max' => 'L’adresse ne doit pas dépasser 500 caractères.',
            'phone.max' => 'Le téléphone ne doit pas dépasser 50 caractères.',
            'is_active.boolean' => 'Le statut doit être un booléen.',
        ]);

        $validated['type'] = InstitutionType::from($validated['type']);

        $institution = Institution::create($validated);

        return redirect()
            ->route('admin.settings.institutions.show', $institution)
            ->with('success', 'Institution créée avec succès.');
    }

    public function show(Institution $institution): View
    {
        $institution->load(['country']);
        $institution->loadCount(['users', 'datasets', 'stations']);

        return view('admin.settings.institutions.show', [
            'institution' => $institution,
        ]);
    }

    public function edit(Institution $institution): View
    {
        return view('admin.settings.institutions.edit', [
            'institution' => $institution,
            'types' => InstitutionType::cases(),
            'countries' => Country::orderBy('name')->get(),
        ]);
    }

    public function update(Request $request, Institution $institution): RedirectResponse
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'short_name' => 'nullable|string|max:50',
            'code' => 'required|string|max:20|unique:institutions,code,' . $institution->id,
            'type' => 'required|in:' . implode(',', array_column(InstitutionType::cases(), 'value')),
            'country_id' => 'required|exists:countries,id',
            'description' => 'nullable|string',
            'address' => 'nullable|string|max:500',
            'phone' => 'nullable|string|max:50',
            'email' => 'nullable|email|max:255',
            'website' => 'nullable|url|max:255',
            'logo_url' => 'nullable|url|max:255',
            'is_active' => 'boolean',
        ], [
            'name.required' => 'Le nom est obligatoire.',
            'name.string' => 'Le nom doit être du texte.',
            'name.max' => 'Le nom ne doit pas dépasser 255 caractères.',
            'short_name.max' => 'Le nom court ne doit pas dépasser 50 caractères.',
            'code.required' => 'Le code est obligatoire.',
            'code.max' => 'Le code ne doit pas dépasser 20 caractères.',
            'code.unique' => 'Ce code est déjà utilisé.',
            'type.required' => 'Le type est obligatoire.',
            'type.in' => 'Le type sélectionné est invalide.',
            'country_id.required' => 'Le pays est obligatoire.',
            'country_id.exists' => 'Le pays sélectionné est invalide.',
            'email.email' => 'L’email est invalide.',
            'email.max' => 'L’email ne doit pas dépasser 255 caractères.',
            'website.url' => 'L’URL du site web est invalide.',
            'website.max' => 'L’URL du site web ne doit pas dépasser 255 caractères.',
            'logo_url.url' => 'L’URL du logo est invalide.',
            'logo_url.max' => 'L’URL du logo ne doit pas dépasser 255 caractères.',
            'address.max' => 'L’adresse ne doit pas dépasser 500 caractères.',
            'phone.max' => 'Le téléphone ne doit pas dépasser 50 caractères.',
            'is_active.boolean' => 'Le statut doit être un booléen.',
        ]);

        $validated['type'] = InstitutionType::from($validated['type']);

        $institution->update($validated);

        return redirect()
            ->route('admin.settings.institutions.show', $institution)
            ->with('success', 'Institution mise à jour avec succès.');
    }

    public function destroy(Institution $institution): RedirectResponse
    {
        if ($institution->users()->exists()) {
            return back()->with('error', 'Impossible de supprimer une institution ayant des utilisateurs.');
        }

        if ($institution->datasets()->exists()) {
            return back()->with('error', 'Impossible de supprimer une institution ayant des datasets.');
        }

        $institution->delete();

        return redirect()
            ->route('admin.settings.institutions.index')
            ->with('success', 'Institution supprimée avec succès.');
    }
}
