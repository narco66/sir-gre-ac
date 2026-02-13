@extends('layouts.portal')

@section('title', 'Cartographie Interactive')
@section('meta_description', 'Carte interactive des ressources en eau d\'Afrique centrale - Stations, bassins et infrastructures')

@push('styles')
<style>
    #map { height: 600px; width: 100%; border-radius: 0.5rem; z-index: 1; }
    .leaflet-popup-content-wrapper { border-radius: 0.5rem; }
    .station-popup h3 { font-weight: 600; font-size: 1rem; margin-bottom: 0.5rem; color: #1e293b; }
    .station-popup .info-row { display: flex; justify-content: space-between; padding: 0.25rem 0; border-bottom: 1px solid #e2e8f0; font-size: 0.875rem; }
    .station-popup .info-row:last-child { border-bottom: none; }
    .station-popup .label { color: #64748b; }
    .station-popup .value { color: #1e293b; font-weight: 500; }
    .layer-control { max-height: 300px; overflow-y: auto; }
</style>
@endpush

@section('content')
<section class="section">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8 space-y-6">
        <x-breadcrumb :items="[
            ['label' => __('portal.nav.home'), 'url' => route('home')],
            ['label' => 'Cartographie'],
        ]" />

        <div class="space-y-3">
            <h1 class="text-3xl sm:text-4xl font-display text-slate-900">Cartographie Interactive</h1>
            <p class="text-base text-slate-700">Explorez les stations hydrométriques, les bassins et les infrastructures de la région CEEAC.</p>
        </div>

        <div class="grid gap-6 lg:grid-cols-[1fr,320px]">
            <!-- Map Container -->
            <div class="space-y-4">
                <div id="map" class="shadow-lg border border-gray-200"></div>
            </div>

            <!-- Sidebar -->
            <div class="space-y-4">
                <!-- Menu Carte -->
                <div class="bg-white rounded-lg shadow p-4">
                    <h2 class="text-lg font-semibold text-gray-900 mb-3">Menu carte</h2>
                    <div class="space-y-3">
                        <div class="grid grid-cols-1 gap-2">
                            <button onclick="map.setView([2.5, 18], 4)" class="w-full px-3 py-2 text-sm bg-white border border-gray-300 rounded-md hover:bg-gray-50 transition">Vue d'ensemble</button>
                            <button onclick="fitToStations()" class="w-full px-3 py-2 text-sm bg-white border border-gray-300 rounded-md hover:bg-gray-50 transition">Ajuster aux stations</button>
                            <button onclick="toggleFullscreen()" class="w-full px-3 py-2 text-sm bg-white border border-gray-300 rounded-md hover:bg-gray-50 transition">Plein ?cran</button>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Fond de carte</label>
                            <select id="basemap-select" class="w-full text-sm rounded-md border-gray-300 focus:border-blue-500 focus:ring-blue-500">
                                <option value="osm">OpenStreetMap</option>
                            </select>
                        </div>
                    </div>
                </div>
                <!-- Layer Control -->
                <div class="bg-white rounded-lg shadow p-4">
                    <h2 class="text-lg font-semibold text-gray-900 mb-3">Couches</h2>
                    <div class="layer-control space-y-2">
                        <label class="flex items-center gap-2 cursor-pointer">
                            <input type="checkbox" id="layer-stations" checked class="rounded border-gray-300 text-blue-600 focus:ring-blue-500">
                            <span class="text-sm text-gray-700">Stations hydrométriques</span>
                        </label>
                        @if(isset($gisLayers))
                        @foreach($gisLayers as $layer)
                        <label class="flex items-center gap-2 cursor-pointer">
                            <input type="checkbox"
                                   data-wms-layer="{{ $layer->full_layer_name }}"
                                   data-wms-url="{{ $layer->wms_url }}"
                                   class="wms-layer-toggle rounded border-gray-300 text-blue-600 focus:ring-blue-500">
                            <span class="text-sm text-gray-700">{{ $layer->name }}</span>
                        </label>
                        @endforeach
                        @endif
                    </div>
                </div>

                <!-- Filters -->
                <div class="bg-white rounded-lg shadow p-4">
                    <h2 class="text-lg font-semibold text-gray-900 mb-3">Filtres</h2>
                    <div class="space-y-3">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Pays</label>
                            <select id="filter-country" class="w-full text-sm rounded-md border-gray-300 focus:border-blue-500 focus:ring-blue-500">
                                <option value="">Tous les pays</option>
                                @if(isset($countries))
                                @foreach($countries as $country)
                                <option value="{{ $country->name }}">{{ $country->name }}</option>
                                @endforeach
                                @endif
                            </select>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Bassin</label>
                            <select id="filter-basin" class="w-full text-sm rounded-md border-gray-300 focus:border-blue-500 focus:ring-blue-500">
                                <option value="">Tous les bassins</option>
                                @if(isset($basins))
                                @foreach($basins as $basin)
                                <option value="{{ $basin->name }}">{{ $basin->name }}</option>
                                @endforeach
                                @endif
                            </select>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Type</label>
                            <select id="filter-type" class="w-full text-sm rounded-md border-gray-300 focus:border-blue-500 focus:ring-blue-500">
                                <option value="">Tous les types</option>
                                <option value="hydrometric">Hydrométrique</option>
                                <option value="pluviometric">Pluviométrique</option>
                                <option value="piezometric">Piézométrique</option>
                                <option value="quality">Qualité</option>
                            </select>
                        </div>
                        <button onclick="applyFilters()" class="w-full px-3 py-2 text-sm bg-blue-600 text-white rounded-md hover:bg-blue-700 transition">Appliquer</button>
                    </div>
                </div>

                <!-- Statistics -->
                <div class="bg-white rounded-lg shadow p-4">
                    <h2 class="text-lg font-semibold text-gray-900 mb-3">Statistiques</h2>
                    <div class="space-y-2 text-sm">
                        <div class="flex justify-between">
                            <span class="text-gray-600">Stations affichées</span>
                            <span id="stats-visible" class="font-semibold text-gray-900">{{ isset($stations) ? count($stations) : 0 }}</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-gray-600">Pays CEEAC</span>
                            <span class="font-semibold text-gray-900">{{ isset($countries) ? count($countries) : 11 }}</span>
                        </div>
                    </div>
                </div>

                <!-- Legend -->
                <div class="bg-white rounded-lg shadow p-4">
                    <h2 class="text-lg font-semibold text-gray-900 mb-3">Légende</h2>
                    <div class="space-y-2 text-sm">
                        <div class="flex items-center gap-2">
                            <div class="w-4 h-4 rounded-full bg-blue-500 border-2 border-white shadow"></div>
                            <span class="text-gray-700">Hydrométrique</span>
                        </div>
                        <div class="flex items-center gap-2">
                            <div class="w-4 h-4 rounded-full bg-green-500 border-2 border-white shadow"></div>
                            <span class="text-gray-700">Pluviométrique</span>
                        </div>
                        <div class="flex items-center gap-2">
                            <div class="w-4 h-4 rounded-full bg-amber-500 border-2 border-white shadow"></div>
                            <span class="text-gray-700">Piézométrique</span>
                        </div>
                        <div class="flex items-center gap-2">
                            <div class="w-4 h-4 rounded-full bg-purple-500 border-2 border-white shadow"></div>
                            <span class="text-gray-700">Qualité</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection

@push('scripts')
<script>
    window.addEventListener('load', () => {
        if (!window.L) {
            console.error('Leaflet non charge. Verifiez Vite ou les assets locaux.');
            return;
        }

        const L = window.L;
        const stations = @json($stations ?? []);
        const geoserverConfig = @json($geoserverConfig ?? ['url' => '', 'workspace' => 'sirgre_ac']);

        window.map = L.map('map').setView([2.5, 18], 4);
        const map = window.map;

        // Use OpenStreetMap tiles
        const osmLayer = L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            maxZoom: 19,
            minZoom: 2,
            attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a> contributors'
        }).addTo(map);

        const typeColors = { 'hydrometric': '#3b82f6', 'pluviometric': '#22c55e', 'piezometric': '#f59e0b', 'quality': '#a855f7', 'unknown': '#6b7280' };

        window.markers = L.markerClusterGroup({ chunkedLoading: true, maxClusterRadius: 50 });
        const markers = window.markers;
        let allMarkers = [];

        stations.forEach(station => {
            const color = typeColors[station.type] || typeColors['unknown'];
            const icon = L.divIcon({
                className: 'custom-marker',
                html: `<div style="background-color: ${color}; width: 20px; height: 20px; border-radius: 50%; border: 2px solid white; box-shadow: 0 2px 4px rgba(0,0,0,0.3);"></div>`,
                iconSize: [20, 20], iconAnchor: [10, 10]
            });

            const marker = L.marker([station.lat, station.lng], { icon });
            marker.stationData = station;
            marker.bindPopup(`
                <div class="station-popup" style="min-width: 180px;">
                    <h3>${station.name}</h3>
                    <div class="info-row"><span class="label">Code</span><span class="value">${station.code}</span></div>
                    <div class="info-row"><span class="label">Type</span><span class="value">${station.type}</span></div>
                    <div class="info-row"><span class="label">Pays</span><span class="value">${station.country || '-'}</span></div>
                    <div class="info-row"><span class="label">Bassin</span><span class="value">${station.basin || '-'}</span></div>
                </div>
            `);
            allMarkers.push(marker);
            markers.addLayer(marker);
        });

        map.addLayer(markers);

        function applyFilters() {
            const cf = document.getElementById('filter-country').value;
            const bf = document.getElementById('filter-basin').value;
            const tf = document.getElementById('filter-type').value;
            markers.clearLayers();
            let count = 0;
            allMarkers.forEach(m => {
                const d = m.stationData;
                if ((!cf || d.country === cf) && (!bf || d.basin === bf) && (!tf || d.type === tf)) {
                    markers.addLayer(m);
                    count++;
                }
            });
            document.getElementById('stats-visible').textContent = count;
        }

        function fitToStations() {
            if (markers.getLayers().length > 0) map.fitBounds(markers.getBounds(), { padding: [50, 50] });
        }

        function toggleFullscreen() {
            const el = document.getElementById('map');
            if (!document.fullscreenElement) {
                el.requestFullscreen();
                el.style.height = '100vh';
            } else {
                document.exitFullscreen();
                el.style.height = '600px';
            }
            setTimeout(() => map.invalidateSize(), 100);
        }

        window.applyFilters = applyFilters;
        window.fitToStations = fitToStations;
        window.toggleFullscreen = toggleFullscreen;

        document.getElementById('layer-stations').addEventListener('change', function() {
            this.checked ? map.addLayer(markers) : map.removeLayer(markers);
        });

        const wmsLayers = {};
        document.querySelectorAll('.wms-layer-toggle').forEach(cb => {
            const layerName = cb.dataset.wmsLayer;
            const wmsUrl = cb.dataset.wmsUrl;
            if (!layerName || !wmsUrl) {
                cb.disabled = true;
                return;
            }
            const layer = L.tileLayer.wms(wmsUrl, {
                layers: layerName,
                format: 'image/png',
                transparent: true,
                maxZoom: 18
            });
            wmsLayers[layerName] = layer;
            cb.addEventListener('change', () => {
                cb.checked ? map.addLayer(layer) : map.removeLayer(layer);
            });
        });

        L.control.scale({ metric: true, imperial: false, position: 'bottomleft' }).addTo(map);

        if (stations.length > 0) setTimeout(fitToStations, 500);
    });
</script>
@endpush
