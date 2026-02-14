@extends('layouts.admin')

@section('title', 'Wizard Styles/Couches')
@section('header', 'Wizard de liaison style/couche')

@push('styles')
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" integrity="sha256-p4NxAoJBhIIN+hmNHrzRCf9tD/miZyoHS5obTRR9BMY=" crossorigin="">
@endpush

@section('content')
    <div class="space-y-6">
        <div class="bg-white rounded-lg shadow p-6">
            <form method="POST" action="{{ route('admin.styles-wizard.apply') }}" class="space-y-4">
                @csrf
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label for="layer_id" class="block text-sm font-medium text-gray-700 mb-1">1) Choisir la couche</label>
                        <select id="layer_id" name="layer_id" required class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 @error('layer_id') border-red-500 @enderror">
                            <option value="">Selectionner...</option>
                            @foreach($layers as $layer)
                                <option value="{{ $layer->id }}"
                                    data-full-layer="{{ $layer->full_layer_name }}"
                                    data-workspace="{{ $layer->geoserver_workspace ?: $workspace }}"
                                    {{ (string) old('layer_id', $selectedLayer?->id) === (string) $layer->id ? 'selected' : '' }}>
                                    {{ $layer->name }} ({{ $layer->full_layer_name }})
                                </option>
                            @endforeach
                        </select>
                        @error('layer_id')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
                    </div>
                    <div>
                        <label for="style_id" class="block text-sm font-medium text-gray-700 mb-1">2) Choisir le style</label>
                        <select id="style_id" name="style_id" required class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 @error('style_id') border-red-500 @enderror">
                            <option value="">Selectionner...</option>
                            @foreach($styles as $style)
                                <option value="{{ $style->id }}" data-style-code="{{ $style->code }}"
                                    {{ (string) old('style_id', $selectedStyleId) === (string) $style->id ? 'selected' : '' }}>
                                    {{ $style->code }} - {{ $style->name }}
                                </option>
                            @endforeach
                        </select>
                        @error('style_id')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
                    </div>
                </div>

                <div class="flex items-center gap-6">
                    <label class="inline-flex items-center gap-2">
                        <input type="hidden" name="is_default" value="0">
                        <input type="checkbox" name="is_default" value="1" {{ old('is_default', true) ? 'checked' : '' }}
                               class="rounded border-gray-300 text-blue-600 focus:ring-blue-500">
                        <span class="text-sm text-gray-700">Definir comme style par defaut</span>
                    </label>
                    @can('gis_layers.sync')
                        <label class="inline-flex items-center gap-2">
                            <input type="hidden" name="publish_now" value="0">
                            <input type="checkbox" name="publish_now" value="1" {{ old('publish_now', true) ? 'checked' : '' }}
                                   class="rounded border-gray-300 text-blue-600 focus:ring-blue-500">
                            <span class="text-sm text-gray-700">Publier maintenant sur GeoServer</span>
                        </label>
                    @endcan
                </div>

                <div class="flex items-center justify-end gap-3">
                    <a href="{{ route('admin.gis-layers.index') }}" class="px-4 py-2 bg-gray-200 text-gray-800 rounded-lg hover:bg-gray-300">Annuler</a>
                    <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700">Lier style et couche</button>
                </div>
            </form>
        </div>

        <div class="bg-white rounded-lg shadow p-6">
            <h4 class="text-md font-semibold text-gray-900 mb-3">Previsualisation avant liaison</h4>
            <div id="wizard-preview-map" class="w-full h-[420px] rounded-lg border border-gray-200"></div>
            <p class="mt-2 text-xs text-gray-500">La carte recharge en direct le style choisi sur la couche choisie via WMS.</p>
        </div>
    </div>
@endsection

@push('scripts')
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js" integrity="sha256-20nQCchB9co0qIjJZRGuk2/Z9VM+kNiyxNV1lvTlZBo=" crossorigin=""></script>
    <script>
        (function () {
            const geoserverUrl = @json($geoserverUrl);
            const defaultWorkspace = @json($workspace);
            const layerSelect = document.getElementById('layer_id');
            const styleSelect = document.getElementById('style_id');
            if (!layerSelect || !styleSelect) return;

            const map = L.map('wizard-preview-map').setView([1.5, 16], 4);
            L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                maxZoom: 19,
                attribution: '&copy; OpenStreetMap contributors'
            }).addTo(map);

            let wmsLayer = null;

            function updatePreview() {
                const layerOption = layerSelect.options[layerSelect.selectedIndex];
                const styleOption = styleSelect.options[styleSelect.selectedIndex];
                if (!layerOption || !styleOption || !layerOption.dataset.fullLayer || !styleOption.dataset.styleCode) {
                    return;
                }

                const fullLayer = layerOption.dataset.fullLayer;
                const workspace = layerOption.dataset.workspace || defaultWorkspace;
                const styleCode = styleOption.dataset.styleCode;

                if (wmsLayer) {
                    map.removeLayer(wmsLayer);
                }

                wmsLayer = L.tileLayer.wms(`${geoserverUrl}/${workspace}/wms`, {
                    layers: fullLayer,
                    styles: styleCode,
                    format: 'image/png',
                    transparent: true,
                    version: '1.1.1'
                }).addTo(map);
            }

            layerSelect.addEventListener('change', updatePreview);
            styleSelect.addEventListener('change', updatePreview);
            updatePreview();
        })();
    </script>
@endpush
