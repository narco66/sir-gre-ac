@extends('layouts.admin')

@section('title', 'Infrastructures')
@section('header', 'Infrastructures')

@section('content')
<div class="space-y-6">
    <div class="flex items-center justify-between">
        <div>
            <p class="text-gray-600">Gérez les infrastructures hydrauliques et énergétiques.</p>
        </div>
        @can('create', \App\Models\Infrastructure::class)
        <a href="{{ route('admin.infrastructures.create') }}" class="inline-flex items-center px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition">
            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
            </svg>
            Nouvelle Infrastructure
        </a>
        @endcan
    </div>

    <div class="bg-white rounded-lg shadow p-4">
        <form method="GET" class="grid grid-cols-1 md:grid-cols-5 gap-4">
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Recherche</label>
                <input type="text" name="search" value="{{ request('search') }}"
                    placeholder="Nom, code..."
                    class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Type</label>
                <select name="type" class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                    <option value="">Tous</option>
                    @foreach($types as $type)
                        <option value="{{ $type }}" {{ request('type') === $type ? 'selected' : '' }}>
                            {{ ucfirst(str_replace('_', ' ', $type)) }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Pays</label>
                <select name="country_id" class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                    <option value="">Tous</option>
                    @foreach($countries as $country)
                        <option value="{{ $country->id }}" {{ request('country_id') == $country->id ? 'selected' : '' }}>
                            {{ $country->name }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Bassin</label>
                <select name="basin_id" class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                    <option value="">Tous</option>
                    @foreach($basins as $basin)
                        <option value="{{ $basin->id }}" {{ request('basin_id') == $basin->id ? 'selected' : '' }}>
                            {{ $basin->name }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="flex items-end">
                <button type="submit" class="w-full px-4 py-2 bg-gray-800 text-white rounded-md hover:bg-gray-700 transition">
                    Filtrer
                </button>
            </div>
        </form>
    </div>

    <div class="bg-white rounded-lg shadow overflow-hidden">
        <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Infrastructure</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Type</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Localisation</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Capacite</th>
                    <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-200">
                @forelse($infrastructures as $infrastructure)
                    <tr>
                        <td class="px-6 py-4">
                            <a href="{{ route('admin.infrastructures.show', $infrastructure) }}" class="text-sm font-medium text-blue-600 hover:text-blue-800">
                                {{ $infrastructure->name }}
                            </a>
                            <p class="text-xs text-gray-500">{{ $infrastructure->code }}</p>
                        </td>
                        <td class="px-6 py-4 text-sm text-gray-500">
                            {{ ucfirst(str_replace('_', ' ', $infrastructure->type)) }}
                        </td>
                        <td class="px-6 py-4 text-sm text-gray-500">
                            {{ $infrastructure->country?->name ?? '-' }}
                            @if($infrastructure->basin)
                                <span class="text-xs text-gray-400">/ {{ $infrastructure->basin->name }}</span>
                            @endif
                        </td>
                        <td class="px-6 py-4 text-sm text-gray-500">
                            @if($infrastructure->capacity)
                                {{ number_format($infrastructure->capacity, 2) }} {{ $infrastructure->capacity_unit ?? '' }}
                            @else
                                -
                            @endif
                        </td>
                        <td class="px-6 py-4 text-right text-sm">
                            <a href="{{ route('admin.infrastructures.show', $infrastructure) }}" class="text-blue-600 hover:text-blue-800">
                                Voir
                            </a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="px-6 py-8 text-center text-gray-500">
                            Aucune infrastructure trouvee
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>

        @if($infrastructures->hasPages())
            <div class="px-6 py-4 border-t">
                {{ $infrastructures->links() }}
            </div>
        @endif
    </div>
</div>
@endsection
