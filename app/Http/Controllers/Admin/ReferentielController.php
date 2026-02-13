<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Basin;
use App\Models\Country;
use App\Models\Parameter;
use App\Models\QualityRule;
use App\Models\Unit;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;
use App\Enums\QualitySeverity;

class ReferentielController extends Controller
{
    public function countries(Request $request): View
    {
        $query = Country::withCount(['stations'])
            ->select('countries.*')
            ->selectSub(function ($q) {
                $q->from('basins')
                  ->whereRaw("basins.countries::jsonb ?? countries.code_iso2")
                  ->selectRaw('count(*)');
            }, 'basins_count')
            ->orderBy('name');

        if ($request->filled('search')) {
            $query->where('name', 'ilike', "%{$request->search}%");
        }

        $countries = $query->paginate(20)->withQueryString();

        return view('admin.referentiels.countries', [
            'countries' => $countries,
        ]);
    }

    public function createCountry(): View
    {
        return view('admin.referentiels.countries-create');
    }

    public function storeCountry(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'code_iso2' => 'required|string|size:2|unique:countries,code_iso2',
            'code_iso3' => 'required|string|size:3|unique:countries,code_iso3',
            'code_numeric' => 'nullable|string|max:3',
            'name' => 'required|string|max:255',
            'name_en' => 'nullable|string|max:255',
            'capital' => 'nullable|string|max:255',
            'is_ceeac_member' => 'nullable|boolean',
            'is_active' => 'nullable|boolean',
        ], [
            'code_iso2.required' => 'Le code ISO2 est obligatoire.',
            'code_iso2.size' => 'Le code ISO2 doit contenir 2 caractères.',
            'code_iso2.unique' => 'Le code ISO2 est déjà utilisé.',
            'code_iso3.required' => 'Le code ISO3 est obligatoire.',
            'code_iso3.size' => 'Le code ISO3 doit contenir 3 caractères.',
            'code_iso3.unique' => 'Le code ISO3 est déjà utilisé.',
            'code_numeric.max' => 'Le code numérique ne doit pas dépasser 3 caractères.',
            'name.required' => 'Le nom est obligatoire.',
            'name.max' => 'Le nom ne doit pas dépasser 255 caractères.',
            'name_en.max' => 'Le nom EN ne doit pas dépasser 255 caractères.',
            'capital.max' => 'La capitale ne doit pas dépasser 255 caractères.',
            'is_ceeac_member.boolean' => 'Le champ membre CEEAC doit être un booléen.',
            'is_active.boolean' => 'Le champ actif doit être un booléen.',
        ]);

        Country::create([
            ...$validated,
            'is_ceeac_member' => (bool)($validated['is_ceeac_member'] ?? false),
            'is_active' => (bool)($validated['is_active'] ?? false),
        ]);

        return redirect()
            ->route('admin.referentiels.countries')
            ->with('success', 'Pays ajouté avec succès.');
    }

    public function basins(Request $request): View
    {
        $query = Basin::withCount(['stations'])
            ->orderBy('name');

        if ($request->filled('search')) {
            $query->where('name', 'ilike', "%{$request->search}%");
        }

        if ($request->filled('country_id')) {
            $country = Country::find($request->country_id);
            if ($country) {
                $query->whereJsonContains('countries', $country->code_iso2);
            }
        }

        $basins = $query->paginate(20)->withQueryString();

        return view('admin.referentiels.basins', [
            'basins' => $basins,
            'countries' => Country::orderBy('name')->get(),
        ]);
    }

    public function createBasin(): View
    {
        return view('admin.referentiels.basins-create', [
            'countries' => Country::orderBy('name')->get(),
        ]);
    }

    public function storeBasin(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'code' => 'required|string|max:20|unique:basins,code',
            'name' => 'required|string|max:255',
            'name_en' => 'nullable|string|max:255',
            'description' => 'nullable|string',
            'area_km2' => 'nullable|numeric',
            'is_transboundary' => 'nullable|boolean',
            'countries' => 'nullable|array',
            'countries.*' => 'string|size:2',
            'is_active' => 'nullable|boolean',
        ], [
            'code.required' => 'Le code est obligatoire.',
            'code.max' => 'Le code ne doit pas dépasser 20 caractères.',
            'code.unique' => 'Ce code est déjà utilisé.',
            'name.required' => 'Le nom est obligatoire.',
            'name.max' => 'Le nom ne doit pas dépasser 255 caractères.',
            'name_en.max' => 'Le nom EN ne doit pas dépasser 255 caractères.',
            'area_km2.numeric' => 'La surface doit être un nombre.',
            'is_transboundary.boolean' => 'Le champ transfrontalier doit être un booléen.',
            'countries.array' => 'La liste des pays doit être un tableau.',
            'countries.*.size' => 'Chaque code pays doit contenir 2 caractères.',
            'is_active.boolean' => 'Le champ actif doit être un booléen.',
        ]);

        Basin::create([
            ...$validated,
            'countries' => $validated['countries'] ?? [],
            'is_transboundary' => (bool)($validated['is_transboundary'] ?? false),
            'is_active' => (bool)($validated['is_active'] ?? false),
        ]);

        return redirect()
            ->route('admin.referentiels.basins')
            ->with('success', 'Bassin ajouté avec succès.');
    }

    public function parameters(Request $request): View
    {
        $query = Parameter::withCount(['measurements'])
            ->with(['defaultUnit'])
            ->orderBy('name');

        if ($request->filled('search')) {
            $query->where(function ($q) use ($request) {
                $q->where('name', 'ilike', "%{$request->search}%")
                  ->orWhere('code', 'ilike', "%{$request->search}%");
            });
        }

        if ($request->filled('category')) {
            $query->where('category', $request->category);
        }

        $parameters = $query->paginate(20)->withQueryString();

        // Catégories distinctes
        $categories = Parameter::select('category')
            ->distinct()
            ->whereNotNull('category')
            ->orderBy('category')
            ->pluck('category');

        return view('admin.referentiels.parameters', [
            'parameters' => $parameters,
            'categories' => $categories,
        ]);
    }

    public function createParameter(): View
    {
        return view('admin.referentiels.parameters-create', [
            'units' => Unit::orderBy('name')->get(),
        ]);
    }

    public function storeParameter(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'code' => 'required|string|max:50|unique:parameters,code',
            'name' => 'required|string|max:255',
            'name_en' => 'nullable|string|max:255',
            'category' => 'nullable|string|max:50',
            'default_unit_id' => 'nullable|exists:units,id',
            'min_value' => 'nullable|numeric',
            'max_value' => 'nullable|numeric',
            'alert_threshold_low' => 'nullable|numeric',
            'alert_threshold_high' => 'nullable|numeric',
            'description' => 'nullable|string',
            'measurement_method' => 'nullable|string|max:255',
            'is_active' => 'nullable|boolean',
        ], [
            'code.required' => 'Le code est obligatoire.',
            'code.max' => 'Le code ne doit pas dépasser 50 caractères.',
            'code.unique' => 'Ce code est déjà utilisé.',
            'name.required' => 'Le nom est obligatoire.',
            'name.max' => 'Le nom ne doit pas dépasser 255 caractères.',
            'name_en.max' => 'Le nom EN ne doit pas dépasser 255 caractères.',
            'category.max' => 'La catégorie ne doit pas dépasser 50 caractères.',
            'default_unit_id.exists' => 'L’unité sélectionnée est invalide.',
            'min_value.numeric' => 'La valeur minimale doit être un nombre.',
            'max_value.numeric' => 'La valeur maximale doit être un nombre.',
            'alert_threshold_low.numeric' => 'Le seuil bas doit être un nombre.',
            'alert_threshold_high.numeric' => 'Le seuil haut doit être un nombre.',
            'measurement_method.max' => 'La méthode ne doit pas dépasser 255 caractères.',
            'is_active.boolean' => 'Le champ actif doit être un booléen.',
        ]);

        Parameter::create([
            ...$validated,
            'is_active' => (bool)($validated['is_active'] ?? false),
        ]);

        return redirect()
            ->route('admin.referentiels.parameters')
            ->with('success', 'Paramètre ajouté avec succès.');
    }

    public function units(Request $request): View
    {
        $query = Unit::withCount(['parameters'])
            ->orderBy('name');

        if ($request->filled('search')) {
            $query->where(function ($q) use ($request) {
                $q->where('name', 'ilike', "%{$request->search}%")
                  ->orWhere('symbol', 'ilike', "%{$request->search}%");
            });
        }

        if ($request->filled('dimension')) {
            $query->where('dimension', $request->dimension);
        }

        $units = $query->paginate(20)->withQueryString();

        // Dimensions distinctes
        $dimensions = Unit::select('dimension')
            ->distinct()
            ->whereNotNull('dimension')
            ->orderBy('dimension')
            ->pluck('dimension');

        return view('admin.referentiels.units', [
            'units' => $units,
            'dimensions' => $dimensions,
        ]);
    }

    public function createUnit(): View
    {
        return view('admin.referentiels.units-create');
    }

    public function storeUnit(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'code' => 'required|string|max:50|unique:units,code',
            'name' => 'required|string|max:255',
            'symbol' => 'required|string|max:20',
            'dimension' => 'nullable|string|max:100',
            'conversion_factor' => 'nullable|numeric',
            'base_unit_code' => 'nullable|string|max:50',
            'description' => 'nullable|string',
            'is_active' => 'nullable|boolean',
        ], [
            'code.required' => 'Le code est obligatoire.',
            'code.max' => 'Le code ne doit pas dépasser 50 caractères.',
            'code.unique' => 'Ce code est déjà utilisé.',
            'name.required' => 'Le nom est obligatoire.',
            'name.max' => 'Le nom ne doit pas dépasser 255 caractères.',
            'symbol.required' => 'Le symbole est obligatoire.',
            'symbol.max' => 'Le symbole ne doit pas dépasser 20 caractères.',
            'dimension.max' => 'La dimension ne doit pas dépasser 100 caractères.',
            'conversion_factor.numeric' => 'Le facteur de conversion doit être un nombre.',
            'base_unit_code.max' => 'L’unité de base ne doit pas dépasser 50 caractères.',
            'is_active.boolean' => 'Le champ actif doit être un booléen.',
        ]);

        Unit::create([
            ...$validated,
            'is_active' => (bool)($validated['is_active'] ?? false),
        ]);

        return redirect()
            ->route('admin.referentiels.units')
            ->with('success', 'Unité ajoutée avec succès.');
    }

    public function qualityRules(Request $request): View
    {
        $query = QualityRule::where('is_active', true)
            ->orderBy('category')
            ->orderBy('name');

        if ($request->filled('search')) {
            $query->where('name', 'ilike', "%{$request->search}%");
        }

        if ($request->filled('category')) {
            $query->where('category', $request->category);
        }

        if ($request->filled('severity')) {
            $query->where('severity', $request->severity);
        }

        $rules = $query->paginate(20)->withQueryString();

        // Catégories et sévérités distinctes
        $categories = QualityRule::select('category')
            ->distinct()
            ->whereNotNull('category')
            ->orderBy('category')
            ->pluck('category');

        return view('admin.referentiels.quality-rules', [
            'rules' => $rules,
            'categories' => $categories,
            'severities' => \App\Enums\QualitySeverity::cases(),
        ]);
    }

    public function createQualityRule(): View
    {
        return view('admin.referentiels.quality-rules-create', [
            'severities' => QualitySeverity::cases(),
        ]);
    }

    public function storeQualityRule(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'code' => 'required|string|max:50|unique:quality_rules,code',
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'category' => 'nullable|string|max:100',
            'severity' => 'required|in:' . implode(',', array_column(QualitySeverity::cases(), 'value')),
            'message' => 'nullable|string|max:255',
            'rule_config' => 'nullable|string',
            'is_active' => 'nullable|boolean',
        ], [
            'code.required' => 'Le code est obligatoire.',
            'code.max' => 'Le code ne doit pas dépasser 50 caractères.',
            'code.unique' => 'Ce code est déjà utilisé.',
            'name.required' => 'Le nom est obligatoire.',
            'name.max' => 'Le nom ne doit pas dépasser 255 caractères.',
            'category.max' => 'La catégorie ne doit pas dépasser 100 caractères.',
            'severity.required' => 'La sévérité est obligatoire.',
            'severity.in' => 'La sévérité est invalide.',
            'message.max' => 'Le message ne doit pas dépasser 255 caractères.',
            'is_active.boolean' => 'Le champ actif doit être un booléen.',
        ]);

        $config = null;
        if (!empty($validated['rule_config'])) {
            $config = json_decode($validated['rule_config'], true);
            if (json_last_error() !== JSON_ERROR_NONE) {
                return back()
                    ->withErrors(['rule_config' => 'JSON invalide.'])
                    ->withInput();
            }
        }

        QualityRule::create([
            'code' => $validated['code'],
            'name' => $validated['name'],
            'description' => $validated['description'] ?? null,
            'category' => $validated['category'] ?? null,
            'severity' => $validated['severity'],
            'message' => $validated['message'] ?? null,
            'rule_config' => $config,
            'is_active' => (bool)($validated['is_active'] ?? false),
        ]);

        return redirect()
            ->route('admin.referentiels.quality-rules')
            ->with('success', 'Règle qualité ajoutée avec succès.');
    }
}
