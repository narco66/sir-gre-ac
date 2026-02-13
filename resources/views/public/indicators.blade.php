@extends('layouts.portal')

@section('title', __('portal.indicators.title'))
@section('meta_description', __('portal.indicators.meta'))

@section('content')
    <section class="section">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8 space-y-8">
            <x-breadcrumb :items="[
                ['label' => __('portal.nav.home'), 'url' => route('home')],
                ['label' => __('portal.indicators.title')],
            ]" />

            <div class="space-y-3">
                <h1 class="text-3xl sm:text-4xl font-display text-slate-900">{{ __('portal.indicators.heading') }}</h1>
                <p class="text-base text-slate-700">{{ __('portal.indicators.lead') }}</p>
            </div>

            <div class="grid gap-6 lg:grid-cols-[1fr,2fr]">
                <div class="card">
                    <h2 class="text-lg font-semibold text-slate-900">{{ __('portal.indicators.filters.title') }}</h2>
                    <form class="mt-4 space-y-3">
                        <div>
                            <label class="text-xs text-slate-500">{{ __('portal.indicators.filters.basin') }}</label>
                            <select id="filter-basin" class="input">
                                <option>{{ __('portal.indicators.filters.all') }}</option>
                                <option>Ogooue</option>
                                <option>Sangha</option>
                                <option>Logone</option>
                            </select>
                        </div>
                        <div>
                            <label class="text-xs text-slate-500">{{ __('portal.indicators.filters.period') }}</label>
                            <select id="filter-period" class="input">
                                <option>2025</option>
                                <option>2024</option>
                                <option>2023</option>
                            </select>
                        </div>
                        <button id="filters-apply" type="button" class="btn-primary w-full">{{ __('portal.indicators.filters.apply') }}</button>
                    </form>
                </div>
                <div class="space-y-6">
                    <div class="card card-flat">
                        <h2 class="text-lg font-semibold text-slate-900">{{ __('portal.indicators.charts.title') }}</h2>
                        <p class="mt-2 text-sm text-slate-600">{{ __('portal.indicators.charts.body') }}</p>
                        <div class="mt-4 grid gap-4 md:grid-cols-2">
                            <figure class="chart-placeholder">
                                <svg viewBox="0 0 240 140" role="img" aria-label="{{ __('portal.indicators.charts.chart_1') }}" class="w-full h-full">
                                    <defs>
                                        <linearGradient id="flowLine" x1="0" y1="0" x2="1" y2="0">
                                            <stop offset="0%" stop-color="#016BB3" stop-opacity="0.2" />
                                            <stop offset="100%" stop-color="#016BB3" stop-opacity="0.8" />
                                        </linearGradient>
                                    </defs>
                                    <rect x="0" y="0" width="240" height="140" fill="rgba(1,107,179,0.03)"/>
                                    <polyline id="line-series" points="10,110 50,80 90,92 130,60 170,72 210,40"
                                              fill="none" stroke="url(#flowLine)" stroke-width="3"/>
                                    <circle id="line-point-1" cx="50" cy="80" r="4" fill="#016BB3"/>
                                    <circle id="line-point-2" cx="130" cy="60" r="4" fill="#016BB3"/>
                                    <circle id="line-point-3" cx="210" cy="40" r="4" fill="#016BB3"/>
                                    <text id="line-label-1" x="12" y="130" font-size="10" fill="#5c6b77">2021</text>
                                    <text id="line-label-2" x="110" y="130" font-size="10" fill="#5c6b77">2023</text>
                                    <text id="line-label-3" x="200" y="130" font-size="10" fill="#5c6b77">2025</text>
                                </svg>
                                <figcaption class="sr-only">{{ __('portal.indicators.charts.chart_1') }}</figcaption>
                            </figure>
                            <figure class="chart-placeholder">
                                <svg viewBox="0 0 240 140" role="img" aria-label="{{ __('portal.indicators.charts.chart_2') }}" class="w-full h-full">
                                    <rect x="0" y="0" width="240" height="140" fill="rgba(80,168,65,0.05)"/>
                                    <rect id="bar-1" x="30" y="70" width="30" height="50" fill="#50A841"/>
                                    <rect id="bar-2" x="80" y="50" width="30" height="70" fill="#4C9AB5"/>
                                    <rect id="bar-3" x="130" y="30" width="30" height="90" fill="#016BB3"/>
                                    <rect id="bar-4" x="180" y="85" width="30" height="35" fill="#E31421"/>
                                    <text id="bar-label-1" x="30" y="135" font-size="10" fill="#5c6b77">A</text>
                                    <text id="bar-label-2" x="80" y="135" font-size="10" fill="#5c6b77">B</text>
                                    <text id="bar-label-3" x="130" y="135" font-size="10" fill="#5c6b77">C</text>
                                    <text id="bar-label-4" x="180" y="135" font-size="10" fill="#5c6b77">D</text>
                                </svg>
                                <figcaption class="sr-only">{{ __('portal.indicators.charts.chart_2') }}</figcaption>
                            </figure>
                        </div>
                    </div>
                    <div class="card card-flat">
                        <h2 class="text-lg font-semibold text-slate-900">{{ __('portal.indicators.state.title') }}</h2>
                        <p class="mt-2 text-sm text-slate-600">{{ __('portal.indicators.state.body') }}</p>
                        <div class="mt-4 grid gap-3 sm:grid-cols-2">
                            <div class="flex items-center justify-between rounded-xl border border-slate-100 bg-white/70 px-4 py-3">
                                <span class="text-sm text-slate-600">Disponibilité</span>
                                <span id="stat-availability" class="text-sm font-semibold text-slate-900">--%</span>
                            </div>
                            <div class="flex items-center justify-between rounded-xl border border-slate-100 bg-white/70 px-4 py-3">
                                <span class="text-sm text-slate-600">Qualité</span>
                                <span id="stat-quality" class="text-sm font-semibold text-slate-900">--%</span>
                            </div>
                            <div class="flex items-center justify-between rounded-xl border border-slate-100 bg-white/70 px-4 py-3">
                                <span class="text-sm text-slate-600">Couverture</span>
                                <span id="stat-coverage" class="text-sm font-semibold text-slate-900">--%</span>
                            </div>
                            <div class="flex items-center justify-between rounded-xl border border-slate-100 bg-white/70 px-4 py-3">
                                <span class="text-sm text-slate-600">Alertes</span>
                                <span id="stat-alerts" class="text-sm font-semibold text-slate-900">--%</span>
                            </div>
                        </div>
                        <p class="mt-3 text-xs text-slate-500">Mise a jour: <span id="stat-updated">--/--/----</span></p>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection

@push('scripts')
<script>
    const indicatorsEndpoint = @json(route('indicators.data'));

    function updateLineChart(values, labels) {
        const minY = 20;
        const maxY = 110;
        const xPoints = [10, 50, 90, 130, 170, 210];
        const points = values.map((v, i) => {
            const y = maxY - (Math.max(0, Math.min(100, v)) / 100) * (maxY - minY);
            return `${xPoints[i]},${y.toFixed(1)}`;
        });
        const series = document.getElementById('line-series');
        if (series) series.setAttribute('points', points.join(' '));

        const circleIds = ['line-point-1', 'line-point-2', 'line-point-3'];
        const circleIndexes = [1, 3, 5];
        circleIds.forEach((id, idx) => {
            const circle = document.getElementById(id);
            const pointIndex = circleIndexes[idx];
            if (!circle) return;
            const [x, y] = points[pointIndex].split(',');
            circle.setAttribute('cx', x);
            circle.setAttribute('cy', y);
        });

        const labelIds = ['line-label-1', 'line-label-2', 'line-label-3'];
        const labelIndexes = [1, 3, 5];
        labelIds.forEach((id, idx) => {
            const label = document.getElementById(id);
            if (!label) return;
            label.textContent = labels[labelIndexes[idx]] ?? label.textContent;
        });
    }

    function updateBarChart(values, labels) {
        const maxY = 120;
        const maxHeight = 80;
        values.forEach((v, idx) => {
            const value = Math.max(0, Math.min(100, v));
            const height = (value / 100) * maxHeight;
            const rect = document.getElementById(`bar-${idx + 1}`);
            if (!rect) return;
            rect.setAttribute('height', height.toFixed(1));
            rect.setAttribute('y', (maxY - height).toFixed(1));
            const label = document.getElementById(`bar-label-${idx + 1}`);
            if (label) label.textContent = labels[idx] ?? label.textContent;
        });
    }

    function updateSummary(summary) {
        const set = (id, value) => {
            const el = document.getElementById(id);
            if (el) el.textContent = value;
        };
        set('stat-availability', `${summary.availability}%`);
        set('stat-quality', `${summary.quality}%`);
        set('stat-coverage', `${summary.coverage}%`);
        set('stat-alerts', `${summary.alerts}%`);
        set('stat-updated', summary.updated_at);
    }

    async function loadIndicators() {
        const basin = document.getElementById('filter-basin').value || 'all';
        const period = document.getElementById('filter-period').value || '2025';
        const params = new URLSearchParams({ basin, period });
        const response = await fetch(`${indicatorsEndpoint}?${params.toString()}`);
        if (!response.ok) return;
        const data = await response.json();
        updateLineChart(data.line || [], data.labels?.line || []);
        updateBarChart(data.bars || [], data.labels?.bars || []);
        if (data.summary) updateSummary(data.summary);
    }

    document.addEventListener('DOMContentLoaded', () => {
        const applyBtn = document.getElementById('filters-apply');
        if (applyBtn) applyBtn.addEventListener('click', loadIndicators);
        loadIndicators();
    });
</script>
@endpush
