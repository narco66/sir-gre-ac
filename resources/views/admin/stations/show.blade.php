@extends('layouts.admin')

@section('title', $station->name)
@section('header', 'Détails de la Station')

@section('content')
<div class="space-y-6">
    @if(request()->boolean('created'))
        <div class="alert-success" role="status">
            Station créée avec succès.
        </div>
    @endif

    <!-- Header -->
    <div class="bg-white rounded-lg shadow p-6">
        <div class="flex items-start justify-between">
            <div>
                <h2 class="text-2xl font-bold text-gray-900">{{ $station->name }}</h2>
                <p class="text-sm text-gray-500 mt-1">{{ $station->code }}</p>
            </div>
            <div class="flex items-center space-x-3">
                <span class="px-3 py-1 text-sm rounded-full bg-{{ $station->type->color() }}-100 text-{{ $station->type->color() }}-800">
                    {{ $station->type->label() }}
                </span>
                @if($station->is_active)
                    <span class="inline-flex items-center px-3 py-1 text-sm rounded-full bg-green-100 text-green-800">
                        <span class="w-2 h-2 mr-1 bg-green-500 rounded-full"></span>
                        Active
                    </span>
                @else
                    <span class="inline-flex items-center px-3 py-1 text-sm rounded-full bg-gray-100 text-gray-800">
                        <span class="w-2 h-2 mr-1 bg-gray-400 rounded-full"></span>
                        Inactive
                    </span>
                @endif
            </div>
        </div>

        @if($station->description)
            <p class="mt-4 text-gray-600">{{ $station->description }}</p>
        @endif

        <div class="mt-6 flex flex-wrap gap-3">
            @can('update', $station)
                <a href="{{ route('admin.stations.edit', $station) }}" class="inline-flex items-center px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition">
                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                    </svg>
                    Modifier
                </a>
            @endcan

            <a href="{{ route('admin.measurements.index', ['station_id' => $station->id]) }}" class="inline-flex items-center px-4 py-2 bg-gray-600 text-white rounded-lg hover:bg-gray-700 transition">
                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path>
                </svg>
                Voir les mesures
            </a>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Main Content -->
        <div class="lg:col-span-2 space-y-6">
            <!-- Map -->
            <div class="bg-white rounded-lg shadow overflow-hidden">
                <div class="p-4 border-b">
                    <h3 class="text-lg font-medium text-gray-900">Localisation</h3>
                </div>
                <div id="station-map" class="h-64 bg-gray-100">
                    <div class="flex items-center justify-center h-full text-gray-500">
                        <div class="text-center">
                            <svg class="w-12 h-12 mx-auto text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path>
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path>
                            </svg>
                            <p class="mt-2">{{ number_format($station->latitude, 6) }}, {{ number_format($station->longitude, 6) }}</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Statistics -->
            <div class="bg-white rounded-lg shadow p-6">
                <h3 class="text-lg font-medium text-gray-900 mb-4">Statistiques</h3>
                <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
                    <div class="text-center p-4 bg-gray-50 rounded-lg">
                        <p class="text-2xl font-bold text-blue-600">{{ number_format($station->measurements_count ?? 0) }}</p>
                        <p class="text-sm text-gray-500">Mesures totales</p>
                    </div>
                    <div class="text-center p-4 bg-gray-50 rounded-lg">
                        <p class="text-2xl font-bold text-green-600">{{ $station->parameters()->count() }}</p>
                        <p class="text-sm text-gray-500">Paramètres</p>
                    </div>
                    <div class="text-center p-4 bg-gray-50 rounded-lg">
                        @php
                            $minDate = $station->measurements()->min('measured_at');
                        @endphp
                        @if($minDate)
                            <p class="text-2xl font-bold text-purple-600">
                                {{ \Carbon\Carbon::parse($minDate)->format('Y') }}
                            </p>
                        @else
                            <p class="text-2xl font-bold text-gray-400">-</p>
                        @endif
                        <p class="text-sm text-gray-500">Depuis</p>
                    </div>
                    <div class="text-center p-4 bg-gray-50 rounded-lg">
                        @php
                            $maxDate = $station->measurements()->max('measured_at');
                        @endphp
                        @if($maxDate)
                            <p class="text-2xl font-bold text-orange-600">
                                {{ \Carbon\Carbon::parse($maxDate)->format('d/m/Y') }}
                            </p>
                        @else
                            <p class="text-2xl font-bold text-gray-400">-</p>
                        @endif
                        <p class="text-sm text-gray-500">Dernière mesure</p>
                    </div>
                </div>
            </div>

            <!-- Recent Measurements -->
            <div class="bg-white rounded-lg shadow">
                <div class="p-6 border-b">
                    <div class="flex items-center justify-between">
                        <h3 class="text-lg font-medium text-gray-900">Mesures récentes</h3>
                        <a href="{{ route('admin.measurements.index', ['station_id' => $station->id]) }}" class="text-sm text-blue-600 hover:text-blue-800">
                            Voir toutes →
                        </a>
                    </div>
                </div>
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Date/Heure</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Paramètre</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Valeur</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Statut</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200">
                            @forelse($station->measurements()->with(['parameter', 'unit'])->latest('measured_at')->limit(10)->get() as $measurement)
                                <tr>
                                    <td class="px-6 py-4 text-sm text-gray-900">{{ $measurement->measured_at->format('d/m/Y H:i') }}</td>
                                    <td class="px-6 py-4 text-sm text-gray-500">{{ $measurement->parameter?->name ?? '-' }}</td>
                                    <td class="px-6 py-4 text-sm font-medium text-gray-900">
                                        {{ number_format($measurement->value, 2) }} {{ $measurement->unit?->symbol ?? '' }}
                                    </td>
                                    <td class="px-6 py-4">
                                        @if($measurement->validation_status === 'validated')
                                            <span class="px-2 py-1 text-xs rounded-full bg-green-100 text-green-800">Validée</span>
                                        @elseif($measurement->validation_status === 'proposed')
                                            <span class="px-2 py-1 text-xs rounded-full bg-yellow-100 text-yellow-800">À valider</span>
                                        @else
                                            <span class="px-2 py-1 text-xs rounded-full bg-gray-100 text-gray-800">Brouillon</span>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="px-6 py-8 text-center text-gray-500">
                                        Aucune mesure enregistrée
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- Sidebar -->
        <div class="space-y-6">
            <!-- Location Info -->
            <div class="bg-white rounded-lg shadow p-6">
                <h3 class="text-lg font-medium text-gray-900 mb-4">Localisation</h3>
                <dl class="space-y-4">
                    <div>
                        <dt class="text-sm font-medium text-gray-500">Coordonnées</dt>
                        <dd class="mt-1 text-sm text-gray-900">
                            {{ number_format($station->latitude, 6) }}° N<br>
                            {{ number_format($station->longitude, 6) }}° E
                        </dd>
                    </div>
                    @if($station->altitude)
                        <div>
                            <dt class="text-sm font-medium text-gray-500">Altitude</dt>
                            <dd class="mt-1 text-sm text-gray-900">{{ number_format($station->altitude, 1) }} m</dd>
                        </div>
                    @endif
                    <div>
                        <dt class="text-sm font-medium text-gray-500">Pays</dt>
                        <dd class="mt-1 text-sm text-gray-900">{{ $station->country?->name ?? '-' }}</dd>
                    </div>
                    @if($station->basin)
                        <div>
                            <dt class="text-sm font-medium text-gray-500">Bassin</dt>
                            <dd class="mt-1 text-sm text-gray-900">{{ $station->basin->name }}</dd>
                        </div>
                    @endif
                    @if($station->waterbody)
                        <div>
                            <dt class="text-sm font-medium text-gray-500">Cours d'eau</dt>
                            <dd class="mt-1 text-sm text-gray-900">{{ $station->waterbody }}</dd>
                        </div>
                    @endif
                </dl>
            </div>

            <!-- Technical Info -->
            <div class="bg-white rounded-lg shadow p-6">
                <h3 class="text-lg font-medium text-gray-900 mb-4">Informations techniques</h3>
                <dl class="space-y-4">
                    <div>
                        <dt class="text-sm font-medium text-gray-500">Institution</dt>
                        <dd class="mt-1 text-sm text-gray-900">{{ $station->institution?->name ?? '-' }}</dd>
                    </div>
                    @if($station->operator)
                        <div>
                            <dt class="text-sm font-medium text-gray-500">Opérateur</dt>
                            <dd class="mt-1 text-sm text-gray-900">{{ $station->operator }}</dd>
                        </div>
                    @endif
                    @if($station->installation_date)
                        <div>
                            <dt class="text-sm font-medium text-gray-500">Date d'installation</dt>
                            <dd class="mt-1 text-sm text-gray-900">{{ $station->installation_date->format('d/m/Y') }}</dd>
                        </div>
                    @endif
                    @if($station->dataset)
                        <div>
                            <dt class="text-sm font-medium text-gray-500">Dataset</dt>
                            <dd class="mt-1 text-sm">
                                <a href="{{ route('admin.datasets.show', $station->dataset) }}" class="text-blue-600 hover:text-blue-800">
                                    {{ $station->dataset->title }}
                                </a>
                            </dd>
                        </div>
                    @endif
                </dl>
            </div>

            <!-- Dates -->
            <div class="bg-white rounded-lg shadow p-6">
                <h3 class="text-lg font-medium text-gray-900 mb-4">Dates</h3>
                <dl class="space-y-4">
                    <div>
                        <dt class="text-sm font-medium text-gray-500">Créée le</dt>
                        <dd class="mt-1 text-sm text-gray-900">{{ $station->created_at->format('d/m/Y H:i') }}</dd>
                    </div>
                    <div>
                        <dt class="text-sm font-medium text-gray-500">Modifiée le</dt>
                        <dd class="mt-1 text-sm text-gray-900">{{ $station->updated_at->format('d/m/Y H:i') }}</dd>
                    </div>
                </dl>
            </div>

            <!-- Monitored Parameters -->
            @php
                $monitoredParams = $station->measurements()
                    ->select('parameter_id')
                    ->distinct()
                    ->with('parameter')
                    ->get()
                    ->pluck('parameter')
                    ->filter();
            @endphp
            @if($monitoredParams->count() > 0)
                <div class="bg-white rounded-lg shadow p-6">
                    <h3 class="text-lg font-medium text-gray-900 mb-4">Paramètres mesurés</h3>
                    <div class="flex flex-wrap gap-2">
                        @foreach($monitoredParams as $param)
                            <span class="px-2 py-1 text-xs bg-blue-100 text-blue-800 rounded">
                                {{ $param->name }}
                            </span>
                        @endforeach
                    </div>
                </div>
            @endif
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', () => {
        if (!window.L) return;
        const mapEl = document.getElementById('station-map');
        if (!mapEl) return;

        const lat = {{ $station->latitude ?? 0 }};
        const lng = {{ $station->longitude ?? 0 }};

        if (!lat || !lng) return;

        // Clear placeholder content
        mapEl.innerHTML = '';

        const map = L.map('station-map').setView([lat, lng], 10);
        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            maxZoom: 19,
            attribution: '&copy; OpenStreetMap'
        }).addTo(map);

        const marker = L.marker([lat, lng]).addTo(map);
        marker.bindPopup('<strong>{{ $station->name }}</strong><br>{{ $station->code }}').openPopup();
    });
</script>
@endpush
