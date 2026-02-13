@extends('layouts.admin')

@section('title', 'Mesures')
@section('header', 'Mesures')

@section('content')
<div class="space-y-6">
    <div class="flex items-center justify-between">
        <div>
            <p class="text-gray-600">Gérez les mesures collectées par station et par jeu de données.</p>
        </div>
        @can('create', \App\Models\Measurement::class)
        <a href="{{ route('admin.measurements.create') }}" class="inline-flex items-center px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition">
            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
            </svg>
            Nouvelle Mesure
        </a>
        @endcan
    </div>

    <div class="bg-white rounded-lg shadow p-4">
        <form method="GET" class="grid grid-cols-1 md:grid-cols-7 gap-4">
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Recherche</label>
                <input type="text" name="search" value="{{ request('search') }}"
                    placeholder="Station..."
                    class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Station</label>
                <select name="station_id" class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                    <option value="">Toutes</option>
                    @foreach($stations as $station)
                        <option value="{{ $station->id }}" {{ request('station_id') == $station->id ? 'selected' : '' }}>
                            {{ $station->name }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Dataset</label>
                <select name="dataset_id" class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                    <option value="">Tous</option>
                    @foreach($datasets as $dataset)
                        <option value="{{ $dataset->id }}" {{ request('dataset_id') == $dataset->id ? 'selected' : '' }}>
                            {{ $dataset->title }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Parametre</label>
                <select name="parameter_id" class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                    <option value="">Tous</option>
                    @foreach($parameters as $parameter)
                        <option value="{{ $parameter->id }}" {{ request('parameter_id') == $parameter->id ? 'selected' : '' }}>
                            {{ $parameter->name }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Statut</label>
                <select name="validation_status" class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                    <option value="">Tous</option>
                    <option value="validated" {{ request('validation_status') === 'validated' ? 'selected' : '' }}>Valide</option>
                    <option value="proposed" {{ request('validation_status') === 'proposed' ? 'selected' : '' }}>Propose</option>
                    <option value="rejected" {{ request('validation_status') === 'rejected' ? 'selected' : '' }}>Rejete</option>
                </select>
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Du</label>
                <input type="date" name="date_from" value="{{ request('date_from') }}"
                    class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
            </div>
            <div class="flex items-end gap-2">
                <div class="flex-1">
                    <label class="block text-sm font-medium text-gray-700 mb-1">Au</label>
                    <input type="date" name="date_to" value="{{ request('date_to') }}"
                        class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                </div>
                <button type="submit" class="px-4 py-2 bg-gray-800 text-white rounded-md hover:bg-gray-700 transition">
                    Filtrer
                </button>
            </div>
        </form>
    </div>

    <div class="bg-white rounded-lg shadow overflow-hidden">
        <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Station</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Dataset</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Parametre</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Valeur</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Date</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Statut</th>
                    <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-200">
                @forelse($measurements as $measurement)
                    <tr>
                        <td class="px-6 py-4 text-sm text-gray-900">{{ $measurement->station?->name ?? '-' }}</td>
                        <td class="px-6 py-4 text-sm text-gray-500">{{ $measurement->dataset?->title ?? '-' }}</td>
                        <td class="px-6 py-4 text-sm text-gray-500">{{ $measurement->parameter?->name ?? '-' }}</td>
                        <td class="px-6 py-4 text-sm font-medium text-gray-900">
                            {{ number_format($measurement->value, 2) }} {{ $measurement->unit?->symbol ?? '' }}
                        </td>
                        <td class="px-6 py-4 text-sm text-gray-500">{{ $measurement->measured_at?->format('d/m/Y H:i') }}</td>
                        <td class="px-6 py-4">
                            <span class="px-2 py-1 text-xs rounded-full bg-gray-100 text-gray-800">
                                {{ $measurement->validation_status }}
                            </span>
                        </td>
                        <td class="px-6 py-4 text-right text-sm">
                            <a href="{{ route('admin.measurements.show', $measurement) }}" class="text-blue-600 hover:text-blue-800">
                                Voir
                            </a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="px-6 py-8 text-center text-gray-500">
                            Aucune mesure trouvee
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>

        @if($measurements->hasPages())
            <div class="px-6 py-4 border-t">
                {{ $measurements->links() }}
            </div>
        @endif
    </div>
</div>
@endsection
