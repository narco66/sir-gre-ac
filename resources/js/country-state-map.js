const initCountryStateMap = () => {
    if (!window.L || !window.countryMapConfig) {
        return;
    }

    const config = window.countryMapConfig;
    const map = window.L.map('country-map').setView([2.5, 18], 5);

    window.L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        maxZoom: 19,
        attribution: '&copy; OpenStreetMap contributors',
    }).addTo(map);

    if (Array.isArray(config.bbox) && config.bbox.length === 4) {
        const [[minx, miny, maxx, maxy]] = [config.bbox.map(Number)];
        const bounds = window.L.latLngBounds([[miny, minx], [maxy, maxx]]);
        map.fitBounds(bounds, { padding: [25, 25] });
    }

    const overlays = {};
    const legendContainer = document.getElementById('country-legends');
    const groupsContainer = document.getElementById('country-layer-groups');
    const withDataOnlyToggle = document.getElementById('layers-with-data-only');
    let layerHitsByCode = {};
    let hitsLoaded = false;

    const mountLegend = (layerCode, title, legendUrl, visible) => {
        if (!legendContainer) return;

        let item = legendContainer.querySelector(`[data-legend="${layerCode}"]`);
        if (!item) {
            item = document.createElement('div');
            item.className = 'border border-slate-200 rounded p-2 bg-white';
            item.dataset.legend = layerCode;
            item.innerHTML = `<p class="text-xs font-medium text-slate-700 mb-1">${title}</p><img src="${legendUrl}" alt="Legende ${title}" class="max-w-full">`;
            legendContainer.appendChild(item);
        }

        item.style.display = visible ? 'block' : 'none';
    };

    const mountLayer = (layer, checked = false) => {
        let leafletLayer = null;

        if ((layer.service_type || '').toUpperCase() === 'WMTS' && layer.wmts_url) {
            leafletLayer = window.L.tileLayer(layer.wmts_url, {
                opacity: Number(layer.opacity ?? 0.85),
                minZoom: layer.min_zoom ?? 0,
                maxZoom: layer.max_zoom ?? 22,
            });
        } else {
            const wmsParams = {
                layers: layer.layer_name,
                format: 'image/png',
                transparent: true,
                styles: layer.style || '',
                opacity: Number(layer.opacity ?? 0.85),
            };

            if (layer.cql_filter) {
                wmsParams.CQL_FILTER = layer.cql_filter;
            }

            leafletLayer = window.L.tileLayer.wms(layer.wms_url, wmsParams);
        }

        overlays[layer.code] = leafletLayer;

        const checkbox = document.querySelector(`[data-layer-toggle="${layer.code}"]`);
        if (!checkbox) return;

        checkbox.addEventListener('change', () => {
            if (checkbox.checked) {
                map.addLayer(leafletLayer);
            } else {
                map.removeLayer(leafletLayer);
            }

            mountLegend(layer.code, layer.title, layer.legend_url, checkbox.checked);
        });

        if (checkbox.checked || checked) {
            checkbox.checked = true;
            map.addLayer(leafletLayer);
            mountLegend(layer.code, layer.title, layer.legend_url, true);
        }
    };

    const renderGroups = (categories) => {
        if (!groupsContainer) return;
        groupsContainer.innerHTML = '';

        Object.entries(categories).forEach(([category, layers]) => {
            const group = document.createElement('div');
            const rows = layers.map((layer) => `
                <label class="flex items-start gap-2 text-sm text-slate-700" data-layer-row="${layer.code}">
                    <input type="checkbox" data-layer-toggle="${layer.code}" class="mt-0.5 rounded border-slate-300 text-ceeac-blue focus:ring-ceeac-blue">
                    <span>${layer.title}</span>
                    <span class="text-[11px] text-slate-400 ml-auto" data-layer-hits="${layer.code}"></span>
                </label>
            `).join('');

            group.innerHTML = `
                <p class="text-sm font-semibold text-slate-800 mb-2">${category}</p>
                <div class="space-y-1.5">${rows}</div>
            `;
            groupsContainer.appendChild(group);
        });
    };

    const applyWithDataFilter = (enabled) => {
        if (!groupsContainer) return;

        Object.entries(layerHitsByCode).forEach(([code, value]) => {
            const row = groupsContainer.querySelector(`[data-layer-row="${code}"]`);
            if (!row) return;

            if (!enabled) {
                row.style.display = '';
                return;
            }

            row.style.display = value === true ? '' : 'none';
        });
    };

    const loadHits = async () => {
        if (hitsLoaded || !config.layersHitsEndpoint) {
            return;
        }

        const response = await fetch(config.layersHitsEndpoint, { headers: { 'Accept': 'application/json' } });
        if (!response.ok) {
            return;
        }

        const payload = await response.json();
        const items = payload?.data?.layers || [];

        items.forEach((item) => {
            layerHitsByCode[item.code] = item.has_data === true;
            const hitsLabel = groupsContainer?.querySelector(`[data-layer-hits="${item.code}"]`);
            if (!hitsLabel) return;

            if (item.hits === null || typeof item.hits === 'undefined') {
                hitsLabel.textContent = '';
            } else {
                hitsLabel.textContent = `${item.hits}`;
            }
        });

        hitsLoaded = true;
    };

    const loadLayers = async () => {
        if (!config.layersEndpoint) return;

        const response = await fetch(config.layersEndpoint, { headers: { 'Accept': 'application/json' } });
        if (!response.ok) {
            if (groupsContainer) groupsContainer.innerHTML = '<p class="text-sm text-rose-600">Impossible de charger les couches.</p>';
            return;
        }

        const payload = await response.json();
        const categories = payload?.data?.categories || {};
        const layers = payload?.data?.layers || [];

        renderGroups(categories);

        const firstLayerByCategory = new Set();
        Object.values(categories).forEach((categoryLayers) => {
            if (Array.isArray(categoryLayers) && categoryLayers.length > 0) {
                firstLayerByCategory.add(categoryLayers[0].code);
            }
        });

        layers.forEach((layer) => mountLayer(layer, firstLayerByCategory.has(layer.code)));

        if (withDataOnlyToggle?.checked) {
            await loadHits();
            applyWithDataFilter(true);
        }
    };

    loadLayers();

    if (withDataOnlyToggle) {
        withDataOnlyToggle.addEventListener('change', async () => {
            if (withDataOnlyToggle.checked) {
                await loadHits();
            }
            applyWithDataFilter(withDataOnlyToggle.checked);
        });
    }
};

if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', initCountryStateMap);
} else {
    initCountryStateMap();
}
