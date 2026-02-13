@extends('layouts.admin')

@section('title', 'Stations')
@section('header', 'Gestion des Stations')

@section('content')
<div class="space-y-6">
    <!-- Header with actions -->
    <div class="flex items-center justify-between">
        <div>
            <p class="text-gray-600">Réseau de stations hydrométriques et de mesure</p>
        </div>
        <div class="flex items-center space-x-3">
            <form method="POST" action="{{ route('admin.stations.fix-coordinates') }}">
                @csrf
                <button type="submit" class="inline-flex items-center px-4 py-2 bg-amber-600 text-white rounded-lg hover:bg-amber-700 transition">
                    <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v6h6M20 20v-6h-6M5 19a7 7 0 0012-4h-2a5 5 0 11-5-5V6a7 7 0 00-5 13z"></path>
                    </svg>
                    Corriger coordonnées
                </button>
            </form>
            <a href="{{ route('admin.stations.export-corrected') }}" class="inline-flex items-center px-4 py-2 bg-gray-700 text-white rounded-lg hover:bg-gray-800 transition">
                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 16v-8m0 8l-3-3m3 3l3-3M4 20h16"></path>
                </svg>
                Exporter corrigées
            </a>
            <a href="{{ route('admin.stations.export') }}?{{ http_build_query(request()->query()) }}"
                class="inline-flex items-center px-4 py-2 bg-gray-600 text-white rounded-lg hover:bg-gray-700 transition">
                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"></path>
                </svg>
                Exporter GeoJSON
            </a>
            @can('create', \App\Models\Station::class)
            <a href="{{ route('admin.stations.create') }}" class="inline-flex items-center px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition">
                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
                </svg>
                Nouvelle Station
            </a>
            @endcan
        </div>
    </div>

    <!-- Map Preview -->
    <div class="bg-white rounded-lg shadow overflow-hidden">
        <div id="stations-map" class="h-64 bg-gray-100"></div>
    </div>

    <!-- Filters -->
    <div class="bg-white rounded-lg shadow p-4">
        <form method="GET" class="grid grid-cols-1 md:grid-cols-7 gap-4">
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
                        <option value="{{ $type->value }}" {{ request('type') === $type->value ? 'selected' : '' }}>
                            {{ $type->label() }}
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

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Statut</label>
                <select name="is_active" class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                    <option value="">Tous</option>
                    <option value="1" {{ request('is_active') === '1' ? 'selected' : '' }}>Actives</option>
                    <option value="0" {{ request('is_active') === '0' ? 'selected' : '' }}>Inactives</option>
                </select>
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Coordonnées corrigées</label>
                <select name="coords_corrected" class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                    <option value="">Toutes</option>
                    <option value="1" {{ request('coords_corrected') === '1' ? 'selected' : '' }}>Oui</option>
                    <option value="0" {{ request('coords_corrected') === '0' ? 'selected' : '' }}>Non</option>
                </select>
            </div>

            <div class="flex items-end">
                <button type="submit" class="w-full px-4 py-2 bg-gray-800 text-white rounded-md hover:bg-gray-700 transition">
                    Filtrer
                </button>
            </div>
        </form>
    </div>

    <!-- Table -->
    <div class="bg-white rounded-lg shadow overflow-hidden">
        <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Station</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Type</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Localisation</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Coordonnées</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Statut</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Mesures</th>
                    <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
                </tr>
            </thead>
            <tbody class="bg-white divide-y divide-gray-200">
                @forelse($stations as $station)
                    <tr class="hover:bg-gray-50">
                        <td class="px-6 py-4">
                            <div>
                                <a href="{{ route('admin.stations.show', $station) }}" class="text-sm font-medium text-blue-600 hover:text-blue-800">
                                    {{ $station->name }}
                                </a>
                                <p class="text-xs text-gray-500">{{ $station->code }}</p>
                            </div>
                        </td>
                        <td class="px-6 py-4">
                            <span class="px-2 py-1 text-xs rounded-full bg-{{ $station->type->color() }}-100 text-{{ $station->type->color() }}-800">
                                {{ $station->type->label() }}
                            </span>
                        </td>
                        <td class="px-6 py-4 text-sm text-gray-500">
                            <div>
                                {{ $station->country?->name ?? '-' }}
                                @if($station->basin)
                                    <span class="text-xs text-gray-400">/ {{ $station->basin->name }}</span>
                                @endif
                            </div>
                        </td>
                        <td class="px-6 py-4 text-sm text-gray-500">
                            @if($station->latitude && $station->longitude)
                                <span title="Lat: {{ $station->latitude }}, Lon: {{ $station->longitude }}">
                                    {{ number_format($station->latitude, 4) }}, {{ number_format($station->longitude, 4) }}
                                </span>
                                @if(!empty($station->metadata['coords_swapped_at']))
                                    <span class="ml-2 inline-flex items-center px-2 py-0.5 text-xs rounded-full bg-amber-100 text-amber-800">
                                        Coordonnées inversées corrigées
                                    </span>
                                @endif
                            @else
                                <span class="text-gray-400">-</span>
                            @endif
                        </td>
                        <td class="px-6 py-4">
                            @if($station->is_active)
                                <span class="inline-flex items-center px-2 py-1 text-xs rounded-full bg-green-100 text-green-800">
                                    <span class="w-2 h-2 mr-1 bg-green-500 rounded-full"></span>
                                    Active
                                </span>
                            @else
                                <span class="inline-flex items-center px-2 py-1 text-xs rounded-full bg-gray-100 text-gray-800">
                                    <span class="w-2 h-2 mr-1 bg-gray-400 rounded-full"></span>
                                    Inactive
                                </span>
                            @endif
                        </td>
                        <td class="px-6 py-4 text-sm text-gray-500">
                            {{ number_format($station->measurements_count) }}
                        </td>
                        <td class="px-6 py-4 text-right text-sm">
                            <div class="flex items-center justify-end space-x-2">
                                <a href="{{ route('admin.stations.show', $station) }}" class="text-gray-600 hover:text-gray-800" title="Voir">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path>
                                    </svg>
                                </a>
                                @can('update', $station)
                                <a href="{{ route('admin.stations.edit', $station) }}" class="text-blue-600 hover:text-blue-800" title="Modifier">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                                    </svg>
                                </a>
                                @endcan
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="px-6 py-12 text-center text-gray-500">
                            Aucune station trouvée
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>

        <!-- Pagination -->
        @if($stations->hasPages())
            <div class="px-6 py-4 border-t">
                {{ $stations->links() }}
            </div>
        @endif
    </div>
</div>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', () => {
        const mapEl = document.getElementById('stations-map');
        if (!mapEl) return;

        if (!window.L) {
            mapEl.innerHTML = '<div class="flex items-center justify-center h-full text-gray-500">Leaflet non chargé. Vérifiez Vite ou les assets.</div>';
            return;
        }

        const stations = @json($mapStations ?? []);
        if (!stations.length) {
            mapEl.innerHTML = '<div class="flex items-center justify-center h-full text-gray-500">Aucune station avec coordonnées.</div>';
            return;
        }

        const map = window.L.map('stations-map').setView([2.5, 18], 4);
        window.L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            attribution: '&copy; OpenStreetMap contributors',
            maxZoom: 18
        }).addTo(map);

        const typeColors = { hydrometric: '#3b82f6', pluviometric: '#22c55e', piezometric: '#f59e0b', quality: '#a855f7', unknown: '#6b7280' };
        const hasCluster = typeof window.L.markerClusterGroup === 'function';
        const layer = hasCluster ? window.L.markerClusterGroup({ chunkedLoading: true, maxClusterRadius: 50 }) : window.L.layerGroup();

        stations.forEach(station => {
            let lat = Number(station.lat);
            let lng = Number(station.lng);
            if (!Number.isFinite(lat) || !Number.isFinite(lng)) {
                return;
            }
            const swapped = (Math.abs(lat) > 90 && Math.abs(lng) <= 90) || (Math.abs(lng) > 180 && Math.abs(lat) <= 90);
            if (swapped) {
                const tmp = lat;
                lat = lng;
                lng = tmp;
                if (!window.__stationSwapLogged) window.__stationSwapLogged = {};
                if (!window.__stationSwapLogged[station.id]) {
                    window.__stationSwapLogged[station.id] = true;
                    console.warn('Station coordonnees inversees detectees, auto-swap applique', {
                        id: station.id,
                        code: station.code,
                        name: station.name,
                        raw_lat: station.raw_lat,
                        raw_lng: station.raw_lng
                    });
                }
            }
            const color = typeColors[station.type] || typeColors.unknown;
            const icon = window.L.divIcon({
                className: 'custom-marker',
                html: `<div style="background-color:${color};width:18px;height:18px;border-radius:50%;border:2px solid white;box-shadow:0 1px 3px rgba(0,0,0,0.3);"></div>`,
                iconSize: [18, 18],
                iconAnchor: [9, 9],
            });
            const marker = window.L.marker([lat, lng], { icon });
            marker.bindPopup(`
                <div style="min-width:160px;">
                    <div style="font-weight:600;">${station.name}</div>
                    <div style="font-size:12px;color:#64748b;">${station.code || '-'}</div>
                    <div style="font-size:12px;">Pays: ${station.country || '-'}</div>
                    <div style="font-size:12px;">Bassin: ${station.basin || '-'}</div>
                </div>
            `);
            layer.addLayer(marker);
        });

        layer.addTo(map);
        const bounds = layer.getBounds ? layer.getBounds() : null;
        if (bounds && bounds.isValid()) {
            map.fitBounds(bounds, { padding: [20, 20] });
        }

        const refreshSize = () => map.invalidateSize();
        window.addEventListener('resize', refreshSize);
        map.on('zoomend', refreshSize);
    });
</script>
@endpush
