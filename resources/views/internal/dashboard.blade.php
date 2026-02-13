@extends('layouts.admin')

@section('title', __('portal.internal.dashboard.title'))
@section('header', 'Espace interne')

@section('content')
        <div class="max-w-6xl space-y-8">
            <div class="space-y-2">
                <p class="text-sm text-slate-600">Accès rapide aux modules internes et au suivi des actions.</p>
            </div>

            <div class="grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
                @foreach($kpis as $kpi)
                    <div class="card card-hover">
                        <p class="text-xs uppercase tracking-wide text-slate-500">{{ $kpi['label'] }}</p>
                        <div class="mt-3 text-2xl font-semibold text-slate-900">{{ number_format($kpi['value']) }}</div>
                        <p class="mt-2 text-xs text-slate-500">{{ $kpi['meta'] }}</p>
                    </div>
                @endforeach
            </div>

            <div class="grid gap-6 md:grid-cols-2 xl:grid-cols-3">
                @foreach($quickLinks as $link)
                    <a href="{{ route($link['route']) }}" class="card card-hover">
                        <h2 class="text-lg font-semibold text-slate-900">{{ $link['label'] }}</h2>
                        <p class="mt-2 text-sm text-slate-600">{{ $link['desc'] }}</p>
                    </a>
                @endforeach
            </div>

            <div class="grid gap-6 lg:grid-cols-3">
                <div class="lg:col-span-2 card">
                    <div class="flex flex-wrap items-center justify-between gap-3">
                        <div>
                            <h2 class="text-lg font-semibold text-slate-900">Suivi des demandes</h2>
                            <p class="text-xs text-slate-400">Mise à jour: {{ now()->format('d/m/Y') }}</p>
                        </div>
                        <div class="flex items-center gap-3">
                            <form method="GET" class="flex items-center gap-2">
                                <label for="period" class="text-xs text-slate-500">Période</label>
                                <select id="period" name="period" class="text-xs rounded-lg border border-slate-200 px-2 py-1">
                                    <option value="7" {{ ($period ?? '30') === '7' ? 'selected' : '' }}>7 jours</option>
                                    <option value="14" {{ ($period ?? '30') === '14' ? 'selected' : '' }}>14 jours</option>
                                    <option value="30" {{ ($period ?? '30') === '30' ? 'selected' : '' }}>30 jours</option>
                                    <option value="90" {{ ($period ?? '30') === '90' ? 'selected' : '' }}>90 jours</option>
                                </select>
                                <button type="submit" class="text-xs px-2.5 py-1 rounded-lg bg-slate-900 text-white hover:bg-slate-800">Appliquer</button>
                            </form>
                            <a href="{{ route('admin.workflows.index') }}" class="text-xs text-blue-600 hover:text-blue-800">Voir tout</a>
                        </div>
                    </div>
                    <div class="mt-4 divide-y divide-slate-100">
                        @forelse($requests as $request)
                            <div class="py-3 flex items-start justify-between">
                                <div>
                                    <p class="text-sm font-medium text-slate-900">
                                        {{ $request->dataset?->code ?? 'Dataset' }} — {{ $request->dataset?->title ?? 'Sans titre' }}
                                    </p>
                                    <p class="text-xs text-slate-500 mt-1">
                                        Soumis par {{ $request->submitter?->name ?? 'Système' }} • Mis à jour {{ $request->updated_at?->diffForHumans() }}
                                    </p>
                                </div>
                                <span class="text-xs font-semibold px-2 py-1 rounded-full bg-blue-50 text-blue-700">
                                    {{ $request->state?->label() ?? 'En cours' }}
                                </span>
                            </div>
                        @empty
                            <p class="py-6 text-sm text-slate-500">Aucune demande en attente.</p>
                        @endforelse
                    </div>
                </div>

                <div class="card">
                    <div class="flex items-center justify-between">
                        <div>
                            <h2 class="text-lg font-semibold text-slate-900">Tableau des validations</h2>
                            <p class="mt-1 text-sm text-slate-600">Historique récent des décisions.</p>
                        </div>
                        <a href="{{ route('admin.workflows.index') }}" class="text-xs text-blue-600 hover:text-blue-800">Voir tout</a>
                    </div>
                    <div class="mt-4 space-y-3">
                        @forelse($validations as $validation)
                            <div class="border border-slate-100 rounded-lg p-3">
                                <p class="text-sm font-medium text-slate-900">
                                    {{ $validation->dataset?->code ?? 'Dataset' }} — {{ $validation->dataset?->title ?? 'Sans titre' }}
                                </p>
                                <p class="text-xs text-slate-500 mt-1">
                                    {{ $validation->user?->name ?? 'Système' }} • {{ $validation->transitioned_at?->format('d/m/Y H:i') }}
                                </p>
                                <span class="inline-flex mt-2 text-xs font-semibold px-2 py-1 rounded-full bg-slate-100 text-slate-700">
                                    {{ $validation->action?->label() ?? 'Action' }}
                                </span>
                            </div>
                        @empty
                            <p class="text-sm text-slate-500">Aucune validation récente.</p>
                        @endforelse
                    </div>
                </div>
            </div>

            <div class="grid gap-6 lg:grid-cols-3">
                <div class="card">
                    <h2 class="text-lg font-semibold text-slate-900">Qualité des données</h2>
                    <p class="mt-1 text-sm text-slate-600">Synthèse des contrôles sur {{ $period ?? 30 }} jours.</p>
                    <div class="mt-4 space-y-3">
                        <div class="flex items-center justify-between text-sm">
                            <span class="text-slate-600">Contrôles exécutés</span>
                            <span class="font-semibold text-slate-900">{{ number_format($qualitySnapshot['checks']) }}</span>
                        </div>
                        <div class="flex items-center justify-between text-sm">
                            <span class="text-slate-600">Anomalies détectées</span>
                            <span class="font-semibold text-red-600">{{ number_format($qualitySnapshot['issues']) }}</span>
                        </div>
                        <div class="pt-2">
                            <p class="text-xs text-slate-500 mb-2">Taux de conformité</p>
                            <div class="w-full h-2 bg-slate-100 rounded-full overflow-hidden">
                                <div class="h-full bg-emerald-500" style="width: {{ $qualitySnapshot['rate'] ?? 0 }}%"></div>
                            </div>
                            <p class="mt-2 text-xs text-slate-500">
                                {{ $qualitySnapshot['rate'] !== null ? $qualitySnapshot['rate'] . '%' : 'Non disponible' }}
                            </p>
                        </div>
                    </div>
                </div>

                <div class="card">
                    <h2 class="text-lg font-semibold text-slate-900">Réseau d’observation</h2>
                    <p class="mt-1 text-sm text-slate-600">Couverture et disponibilité des stations.</p>
                    <div class="mt-4 space-y-3">
                        <div class="flex items-center justify-between text-sm">
                            <span class="text-slate-600">Stations actives</span>
                            <span class="font-semibold text-slate-900">{{ number_format($networkSnapshot['active']) }}</span>
                        </div>
                        <div class="flex items-center justify-between text-sm">
                            <span class="text-slate-600">Géolocalisées</span>
                            <span class="font-semibold text-slate-900">{{ number_format($networkSnapshot['with_coords']) }}</span>
                        </div>
                        <div class="pt-2">
                            <p class="text-xs text-slate-500 mb-2">Couverture cartographique</p>
                            <div class="w-full h-2 bg-slate-100 rounded-full overflow-hidden">
                                <div class="h-full bg-blue-500" style="width: {{ $networkSnapshot['coverage'] }}%"></div>
                            </div>
                            <p class="mt-2 text-xs text-slate-500">{{ $networkSnapshot['coverage'] }}%</p>
                        </div>
                    </div>
                </div>

                <div class="card">
                    <h2 class="text-lg font-semibold text-slate-900">Alertes opérationnelles</h2>
                    <p class="mt-1 text-sm text-slate-600">Points d’attention à court terme.</p>
                    <div class="mt-4 space-y-3">
                        @foreach($alerts as $alert)
                            <div class="flex items-center justify-between text-sm border border-slate-100 rounded-lg px-3 py-2">
                                <span class="text-slate-600">{{ $alert['label'] }}</span>
                                <span class="font-semibold {{ $alert['status'] === 'warning' ? 'text-amber-600' : 'text-emerald-600' }}">
                                    {{ number_format($alert['value']) }}
                                </span>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>

            <div class="grid gap-6 lg:grid-cols-3">
                <div class="card lg:col-span-2">
                    <div class="flex items-center justify-between mb-4">
                        <div>
                            <h2 class="text-lg font-semibold text-slate-900">Couverture rapide</h2>
                            <p class="text-sm text-slate-600">Mini‑carte des stations actives.</p>
                        </div>
                        <a href="{{ route('admin.stations.index') }}" class="text-xs text-blue-600 hover:text-blue-800">Voir la carte</a>
                    </div>
                    <div id="mini-map" class="h-64 rounded-xl border border-slate-200 bg-slate-50"></div>
                </div>

                <div class="card">
                    <h2 class="text-lg font-semibold text-slate-900">Stations en retard de télémesure</h2>
                    <p class="mt-1 text-sm text-slate-600">Dernière mesure &gt; {{ $telemetryThresholdDays }} jours.</p>
                    <div class="mt-4 space-y-3">
                        @forelse($delayedStations as $station)
                            <div class="flex items-center justify-between text-sm border border-slate-100 rounded-lg px-3 py-2">
                                <div>
                                    <p class="font-semibold text-slate-900">{{ $station->name }}</p>
                                    <p class="text-xs text-slate-500">{{ $station->country?->name ?? '—' }}</p>
                                </div>
                                <span class="text-xs text-amber-600">
                                    {{ $station->last_measured_at?->diffForHumans() ?? 'Jamais' }}
                                </span>
                            </div>
                        @empty
                            <p class="text-sm text-slate-500">Aucune station en retard.</p>
                        @endforelse
                    </div>
                </div>
            </div>

            <div class="grid gap-6 lg:grid-cols-2">
                <div class="card">
                    <h2 class="text-lg font-semibold text-slate-900">Disponibilité par bassin</h2>
                    <p class="mt-1 text-sm text-slate-600">Stations géolocalisées / actives.</p>
                    <div class="mt-4 space-y-3">
                        @foreach($basinCoverage as $basin)
                            <div>
                                <div class="flex items-center justify-between text-sm">
                                    <span class="text-slate-700">{{ $basin['label'] }}</span>
                                    <span class="text-xs text-slate-500">{{ $basin['coords'] }}/{{ $basin['active'] }}</span>
                                </div>
                                <div class="mt-2 h-2 bg-slate-100 rounded-full overflow-hidden">
                                    <div class="h-full bg-emerald-500" style="width: {{ $basin['coverage'] }}%"></div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>

                <div class="card">
                    <h2 class="text-lg font-semibold text-slate-900">Disponibilité par pays</h2>
                    <p class="mt-1 text-sm text-slate-600">Stations géolocalisées / actives.</p>
                    <div class="mt-4 space-y-3">
                        @foreach($countryCoverage as $country)
                            <div>
                                <div class="flex items-center justify-between text-sm">
                                    <span class="text-slate-700">{{ $country['label'] }}</span>
                                    <span class="text-xs text-slate-500">{{ $country['coords'] }}/{{ $country['active'] }}</span>
                                </div>
                                <div class="mt-2 h-2 bg-slate-100 rounded-full overflow-hidden">
                                    <div class="h-full bg-blue-500" style="width: {{ $country['coverage'] }}%"></div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', () => {
        if (!window.L) return;
        const mapEl = document.getElementById('mini-map');
        if (!mapEl) return;

        const map = L.map('mini-map', { zoomControl: false, attributionControl: false }).setView([2.5, 16.5], 4);
        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            maxZoom: 19,
            minZoom: 2,
            attribution: '&copy; OpenStreetMap'
        }).addTo(map);

        const points = @json($miniMapStations);
        const bounds = [];
        points.forEach((s) => {
            if (!s.lat || !s.lng) return;
            const marker = L.circleMarker([s.lat, s.lng], {
                radius: 4,
                color: '#016BB3',
                weight: 1,
                fillColor: '#4C9AB5',
                fillOpacity: 0.8,
            }).addTo(map);
            const label = s.country ? `${s.name} (${s.country})` : s.name;
            marker.bindTooltip(label, { direction: 'top' });
            bounds.push([s.lat, s.lng]);
        });

        if (bounds.length > 0) {
            map.fitBounds(bounds, { padding: [20, 20] });
        }
    });
</script>
@endpush
