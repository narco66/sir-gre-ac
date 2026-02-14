@extends('layouts.admin')

@section('title', 'Partenariats institutionnels')
@section('header', 'Partenariats institutionnels')

@section('content')
<div class="space-y-6">
    <div class="flex items-center justify-between">
        <p class="text-slate-600">Gérez les institutions autorisées à partager leurs données entre elles.</p>
    </div>

    @if($missingTable)
        <div class="alert-error" role="alert">
            La table <code>institution_partners</code> est absente. Exécutez <code>php artisan migrate</code>.
        </div>
    @endif

    <div class="bg-white rounded-lg shadow p-4">
        <h2 class="text-sm font-semibold text-slate-900 mb-3">Nouveau partenariat</h2>
        <form method="POST" action="{{ route('admin.settings.institution-partners.store') }}" class="grid grid-cols-1 md:grid-cols-4 gap-4">
            @csrf
            <div>
                <label for="institution_id" class="block text-sm font-medium text-slate-700 mb-1">Institution A</label>
                <select id="institution_id" name="institution_id" class="w-full rounded-md border-slate-300 shadow-sm focus:border-blue-500 focus:ring-blue-500" required>
                    <option value="">Sélectionner</option>
                    @foreach($institutions as $institution)
                        <option value="{{ $institution->id }}" @selected(old('institution_id') == $institution->id)>
                            {{ $institution->name }}
                        </option>
                    @endforeach
                </select>
                @error('institution_id') <p class="text-xs text-red-600 mt-1">{{ $message }}</p> @enderror
            </div>
            <div>
                <label for="partner_institution_id" class="block text-sm font-medium text-slate-700 mb-1">Institution B</label>
                <select id="partner_institution_id" name="partner_institution_id" class="w-full rounded-md border-slate-300 shadow-sm focus:border-blue-500 focus:ring-blue-500" required>
                    <option value="">Sélectionner</option>
                    @foreach($institutions as $institution)
                        <option value="{{ $institution->id }}" @selected(old('partner_institution_id') == $institution->id)>
                            {{ $institution->name }}
                        </option>
                    @endforeach
                </select>
                @error('partner_institution_id') <p class="text-xs text-red-600 mt-1">{{ $message }}</p> @enderror
            </div>
            <div class="flex items-end">
                <label class="inline-flex items-center gap-2 text-sm text-slate-700">
                    <input type="checkbox" name="is_active" value="1" class="rounded border-slate-300 text-blue-600 shadow-sm" @checked(old('is_active', true))>
                    Actif
                </label>
            </div>
            <div class="flex items-end">
                <button type="submit" class="w-full px-4 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700 transition" @disabled($missingTable)>
                    Enregistrer
                </button>
            </div>
        </form>
    </div>

    @php
        $rows = $partnerships instanceof \Illuminate\Pagination\LengthAwarePaginator ? $partnerships : collect($partnerships);
    @endphp

    <div class="bg-white rounded-lg shadow overflow-hidden">
        <div class="px-4 py-3 border-b border-slate-200">
            <form method="GET" class="grid grid-cols-1 md:grid-cols-3 gap-3">
                <div>
                    <input type="text" name="search" value="{{ request('search') }}" placeholder="Rechercher une institution"
                           class="w-full rounded-md border-slate-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                </div>
                <div>
                    <select name="institution_id" class="w-full rounded-md border-slate-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                        <option value="">Toutes les institutions</option>
                        @foreach($institutions as $institution)
                            <option value="{{ $institution->id }}" @selected((string) request('institution_id') === (string) $institution->id)>
                                {{ $institution->name }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <button type="submit" class="w-full px-4 py-2 bg-slate-800 text-white rounded-md hover:bg-slate-700 transition">Filtrer</button>
                </div>
            </form>
        </div>

        <table class="min-w-full divide-y divide-slate-200">
            <thead class="bg-slate-50">
            <tr>
                <th class="px-6 py-3 text-left text-xs font-medium text-slate-500 uppercase tracking-wider">Institution A</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-slate-500 uppercase tracking-wider">Institution B</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-slate-500 uppercase tracking-wider">Statut</th>
                <th class="px-6 py-3 text-right text-xs font-medium text-slate-500 uppercase tracking-wider">Actions</th>
            </tr>
            </thead>
            <tbody class="bg-white divide-y divide-slate-200">
            @forelse($rows as $partnership)
                <tr>
                    <td class="px-6 py-4 text-sm text-slate-700">{{ $partnership->institution_name }}</td>
                    <td class="px-6 py-4 text-sm text-slate-700">{{ $partnership->partner_name }}</td>
                    <td class="px-6 py-4">
                        @if($partnership->is_active)
                            <span class="px-2 py-1 text-xs rounded-full bg-green-100 text-green-800">Actif</span>
                        @else
                            <span class="px-2 py-1 text-xs rounded-full bg-red-100 text-red-800">Inactif</span>
                        @endif
                    </td>
                    <td class="px-6 py-4">
                        <div class="flex justify-end items-center gap-2">
                            <form method="POST" action="{{ route('admin.settings.institution-partners.toggle', $partnership->id) }}">
                                @csrf
                                <button type="submit" class="px-3 py-1.5 text-xs rounded-md border border-slate-300 hover:bg-slate-50">
                                    {{ $partnership->is_active ? 'Désactiver' : 'Activer' }}
                                </button>
                            </form>
                            <form method="POST" action="{{ route('admin.settings.institution-partners.destroy', $partnership->id) }}" onsubmit="return confirm('Supprimer ce partenariat ?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="px-3 py-1.5 text-xs rounded-md border border-red-300 text-red-700 hover:bg-red-50">Supprimer</button>
                            </form>
                        </div>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="4" class="px-6 py-10 text-center text-sm text-slate-500">Aucun partenariat enregistré.</td>
                </tr>
            @endforelse
            </tbody>
        </table>

        @if($partnerships instanceof \Illuminate\Pagination\LengthAwarePaginator && $partnerships->hasPages())
            <div class="px-4 py-3 border-t border-slate-200">
                {{ $partnerships->links() }}
            </div>
        @endif
    </div>
</div>
@endsection

