@extends('layouts.admin')

@section('title', 'Bassins')
@section('header', 'Référentiel des Bassins Hydrographiques')

@section('content')
<div class="space-y-6">
    <div class="flex items-center justify-between">
        <p class="text-gray-600">Grands bassins hydrographiques d'Afrique centrale</p>
        <a href="{{ route('admin.referentiels.basins.create') }}" class="inline-flex items-center px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition">
            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
            </svg>
            Nouveau bassin
        </a>
    </div>

    <!-- Filters -->
    <div class="bg-white rounded-lg shadow p-4">
        <form method="GET" class="grid grid-cols-1 md:grid-cols-3 gap-4">
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Recherche</label>
                <input type="text" name="search" value="{{ request('search') }}"
                    placeholder="Nom du bassin..."
                    class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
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
            <div class="flex items-end">
                <button type="submit" class="w-full px-4 py-2 bg-gray-800 text-white rounded-md hover:bg-gray-700 transition">
                    Filtrer
                </button>
            </div>
        </form>
    </div>

    <!-- Cards -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        @forelse($basins as $basin)
            <div class="bg-white rounded-lg shadow overflow-hidden hover:shadow-lg transition">
                <div class="p-6">
                    <h3 class="text-lg font-semibold text-gray-900">{{ $basin->name }}</h3>
                    @if($basin->code)
                        <p class="text-sm text-gray-500 font-mono">{{ $basin->code }}</p>
                    @endif

                    @if($basin->description)
                        <p class="mt-3 text-sm text-gray-600 line-clamp-2">{{ $basin->description }}</p>
                    @endif

                    <div class="mt-4 flex flex-wrap gap-2">
                        @foreach($basin->countries_models as $country)
                            <span class="inline-flex items-center px-2 py-1 rounded-full text-xs bg-blue-100 text-blue-800">
                                {{ $country->flag ?? '' }} {{ $country->name }}
                            </span>
                        @endforeach
                    </div>

                    <div class="mt-4 pt-4 border-t flex justify-between text-sm text-gray-500">
                        <span>{{ $basin->stations_count }} stations</span>
                        @if($basin->area_km2)
                            <span>{{ number_format($basin->area_km2) }} km²</span>
                        @endif
                    </div>
                </div>
            </div>
        @empty
            <div class="col-span-full text-center py-12 text-gray-500">
                Aucun bassin trouvé
            </div>
        @endforelse
    </div>

    @if($basins->hasPages())
        <div class="mt-6">
            {{ $basins->links() }}
        </div>
    @endif
</div>
@endsection
