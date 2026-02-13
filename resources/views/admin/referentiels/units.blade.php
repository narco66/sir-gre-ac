@extends('layouts.admin')

@section('title', 'Unités')
@section('header', 'Référentiel des Unités de Mesure')

@section('content')
<div class="space-y-6">
    <div class="flex items-center justify-between">
        <p class="text-gray-600">Unités de mesure utilisées dans le système</p>
        <a href="{{ route('admin.referentiels.units.create') }}" class="inline-flex items-center px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition">
            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
            </svg>
            Nouvelle unité
        </a>
    </div>

    <!-- Filters -->
    <div class="bg-white rounded-lg shadow p-4">
        <form method="GET" class="grid grid-cols-1 md:grid-cols-3 gap-4">
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Recherche</label>
                <input type="text" name="search" value="{{ request('search') }}"
                    placeholder="Nom ou symbole..."
                    class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Dimension</label>
                <select name="dimension" class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                    <option value="">Toutes</option>
                    @foreach($dimensions as $dimension)
                        <option value="{{ $dimension }}" {{ request('dimension') === $dimension ? 'selected' : '' }}>
                            {{ $dimension }}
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

    <!-- Grid -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4">
        @forelse($units as $unit)
            <div class="bg-white rounded-lg shadow p-4 hover:shadow-lg transition">
                <div class="flex items-start justify-between">
                    <div>
                        <span class="text-2xl font-bold text-blue-600">{{ $unit->symbol }}</span>
                        <p class="text-sm font-medium text-gray-900 mt-1">{{ $unit->name }}</p>
                    </div>
                    <span class="px-2 py-1 text-xs rounded-full bg-gray-100 text-gray-600">
                        {{ $unit->parameters_count }} param.
                    </span>
                </div>
                @if($unit->dimension)
                    <p class="text-xs text-gray-500 mt-2">{{ $unit->dimension }}</p>
                @endif
                @if($unit->description)
                    <p class="text-xs text-gray-400 mt-1 line-clamp-2">{{ $unit->description }}</p>
                @endif
            </div>
        @empty
            <div class="col-span-full text-center py-12 text-gray-500">
                Aucune unité trouvée
            </div>
        @endforelse
    </div>

    @if($units->hasPages())
        <div class="mt-6">
            {{ $units->links() }}
        </div>
    @endif
</div>
@endsection
