@extends('layouts.admin')

@section('title', 'Pays')
@section('header', 'Référentiel des Pays')

@section('content')
<div class="space-y-6">
    <div class="flex items-center justify-between">
        <p class="text-gray-600">Pays membres de la CEEAC</p>
        <a href="{{ route('admin.referentiels.countries.create') }}" class="inline-flex items-center px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition">
            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
            </svg>
            Nouveau pays
        </a>
    </div>

    <!-- Filters -->
    <div class="bg-white rounded-lg shadow p-4">
        <form method="GET" class="flex items-end space-x-4">
            <div class="flex-1">
                <label class="block text-sm font-medium text-gray-700 mb-1">Recherche</label>
                <input type="text" name="search" value="{{ request('search') }}"
                    placeholder="Nom du pays..."
                    class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
            </div>
            <button type="submit" class="px-4 py-2 bg-gray-800 text-white rounded-md hover:bg-gray-700 transition">
                Filtrer
            </button>
        </form>
    </div>

    <!-- Table -->
    <div class="bg-white rounded-lg shadow overflow-hidden">
        <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Pays</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Code ISO</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Stations</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Bassins</th>
                </tr>
            </thead>
            <tbody class="bg-white divide-y divide-gray-200">
                @forelse($countries as $country)
                    <tr class="hover:bg-gray-50">
                        <td class="px-6 py-4">
                            <div class="flex items-center">
                                @if($country->flag)
                                    <span class="text-2xl mr-3">{{ $country->flag }}</span>
                                @endif
                                <div>
                                    <p class="text-sm font-medium text-gray-900">{{ $country->name }}</p>
                                    @if($country->name_en)
                                        <p class="text-xs text-gray-500">{{ $country->name_en }}</p>
                                    @endif
                                </div>
                            </div>
                        </td>
                        <td class="px-6 py-4 text-sm text-gray-500">
                            <span class="font-mono">{{ $country->code_iso2 }}</span>
                            <span class="text-gray-400">/ {{ $country->code_iso3 }}</span>
                        </td>
                        <td class="px-6 py-4 text-sm text-gray-500">
                            {{ number_format($country->stations_count) }}
                        </td>
                        <td class="px-6 py-4 text-sm text-gray-500">
                            {{ number_format($country->basins_count) }}
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="px-6 py-12 text-center text-gray-500">
                            Aucun pays trouvé
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>

        @if($countries->hasPages())
            <div class="px-6 py-4 border-t">
                {{ $countries->links() }}
            </div>
        @endif
    </div>
</div>
@endsection
