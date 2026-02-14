@extends('layouts.admin')

@section('title', $style->name)
@section('header', 'Detail style SLD')

@section('content')
    <div class="space-y-6">
        <div class="bg-white rounded-lg shadow p-6">
            <div class="flex items-start justify-between">
                <div>
                    <h3 class="text-lg font-semibold text-gray-900">{{ $style->name }}</h3>
                    <p class="text-sm text-gray-500 font-mono">{{ $style->code }}</p>
                </div>
                <div class="flex items-center gap-2">
                    @can('gis_layers.sync')
                        <form method="POST" action="{{ route('admin.styles.publish', $style) }}">
                            @csrf
                            <button class="px-3 py-2 bg-emerald-600 text-white rounded-lg hover:bg-emerald-700">Publier GeoServer</button>
                        </form>
                    @endcan
                    @can('gis_layers.update')
                        <a href="{{ route('admin.styles.edit', $style) }}" class="px-3 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700">Modifier</a>
                    @endcan
                    <a href="{{ route('admin.styles.index') }}" class="px-3 py-2 bg-gray-200 text-gray-800 rounded-lg hover:bg-gray-300">Retour</a>
                </div>
            </div>
            <p class="mt-4 text-sm text-gray-700">{{ $style->description ?: '-' }}</p>
            <div class="mt-4 text-xs text-gray-500">
                Geometrie: <span class="font-medium text-gray-700">{{ $style->geometry_type }}</span>
            </div>
        </div>

        <div class="bg-white rounded-lg shadow p-6">
            <h4 class="text-md font-semibold text-gray-900 mb-3">Previsualisation avant/apres (WMS GetMap)</h4>
            @if($previewLayers->isEmpty())
                <p class="text-sm text-gray-500">Aucune couche active compatible pour previsualisation.</p>
            @else
                <form method="GET" class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1" for="preview_layer_id">Couche</label>
                        <select id="preview_layer_id" name="preview_layer_id" class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                            @foreach($previewLayers as $layer)
                                <option value="{{ $layer->id }}" {{ (string) optional($selectedLayer)->id === (string) $layer->id ? 'selected' : '' }}>
                                    {{ $layer->name }} ({{ $layer->full_layer_name }})
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1" for="before_version_id">Avant (version)</label>
                        <select id="before_version_id" name="before_version_id" class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                            @foreach($allVersions as $version)
                                <option value="{{ $version->id }}" {{ (string) optional($selectedBefore)->id === (string) $version->id ? 'selected' : '' }}>
                                    v{{ $version->version }} - {{ $version->created_at?->format('d/m/Y H:i') }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1" for="after_version_id">Apres (version)</label>
                        <select id="after_version_id" name="after_version_id" class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                            <option value="current" {{ is_null($selectedAfter) ? 'selected' : '' }}>Courant (non versionne)</option>
                            @foreach($allVersions as $version)
                                <option value="{{ $version->id }}" {{ (string) optional($selectedAfter)->id === (string) $version->id ? 'selected' : '' }}>
                                    v{{ $version->version }} - {{ $version->created_at?->format('d/m/Y H:i') }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="md:col-span-3 flex justify-end gap-2">
                        <a href="{{ route('admin.styles.diff-export', [
                            'style' => $style->id,
                            'before_version_id' => optional($selectedBefore)->id,
                            'after_version_id' => optional($selectedAfter)->id ?? 'current',
                        ]) }}"
                           class="px-4 py-2 bg-indigo-600 text-white rounded-lg hover:bg-indigo-700 transition">
                            Export diff
                        </a>
                        <button type="submit" class="px-4 py-2 bg-slate-700 text-white rounded-lg hover:bg-slate-800 transition">Comparer</button>
                    </div>
                </form>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <h5 class="text-sm font-semibold text-gray-800 mb-2">
                            Avant: {{ $selectedBefore ? 'v'.$selectedBefore->version : 'Courant' }}
                        </h5>
                        @if($previewBeforeUrl)
                            <img src="{{ $previewBeforeUrl }}" alt="Preview avant" class="w-full rounded border border-gray-200">
                        @endif
                    </div>
                    <div>
                        <h5 class="text-sm font-semibold text-gray-800 mb-2">
                            Apres: {{ $selectedAfter ? 'v'.$selectedAfter->version : 'Courant' }}
                        </h5>
                        @if($previewAfterUrl)
                            <img src="{{ $previewAfterUrl }}" alt="Preview apres" class="w-full rounded border border-gray-200">
                        @endif
                    </div>
                </div>

                @if($previewBeforeUrl && $previewAfterUrl)
                    <div class="mt-5">
                        <h5 class="text-sm font-semibold text-gray-800 mb-2">Comparaison visuelle slider (avant/apres)</h5>
                        <div class="relative w-full max-w-5xl border border-gray-200 rounded overflow-hidden" id="preview-slider-wrap">
                            <img src="{{ $previewBeforeUrl }}" alt="Avant slider" class="block w-full">
                            <div id="preview-after-overlay" class="absolute inset-y-0 left-0 overflow-hidden" style="width: 50%;">
                                <img src="{{ $previewAfterUrl }}" alt="Apres slider" class="block w-full max-w-none">
                            </div>
                            <div id="preview-divider" class="absolute inset-y-0 border-l-2 border-white" style="left: 50%;"></div>
                        </div>
                        <input id="preview-slider-range" type="range" min="0" max="100" value="50" class="w-full max-w-5xl mt-3">
                    </div>
                @endif
            @endif
        </div>

        <div class="bg-white rounded-lg shadow p-6">
            <h4 class="text-md font-semibold text-gray-900 mb-3">Diff XML lisible</h4>
            <div class="flex items-center gap-2 mb-3">
                <button type="button" class="px-3 py-1.5 rounded bg-slate-800 text-white text-xs" data-diff-mode="unified">Vue unifiée</button>
                <button type="button" class="px-3 py-1.5 rounded bg-slate-100 text-slate-700 text-xs" data-diff-mode="side">Vue côte-à-côte</button>
            </div>

            <div id="diff-unified" class="bg-gray-50 border border-gray-200 rounded overflow-auto max-h-[420px]">
                <table class="min-w-full text-xs font-mono">
                    <tbody>
                        @foreach($xmlDiff as $row)
                            @php
                                $lineClass = match($row['type']) {
                                    'added' => 'bg-emerald-50 text-emerald-800',
                                    'removed' => 'bg-rose-50 text-rose-800',
                                    'skipped' => 'bg-slate-100 text-slate-500',
                                    default => 'text-gray-700'
                                };
                                $prefix = match($row['type']) {
                                    'added' => '+',
                                    'removed' => '-',
                                    'skipped' => '…',
                                    default => ' '
                                };
                            @endphp
                            <tr class="{{ $lineClass }}">
                                <td class="px-2 py-0.5 w-6 align-top">{{ $prefix }}</td>
                                <td class="px-2 py-0.5 w-12 text-right text-slate-400">{{ $row['before_line'] ?? '' }}</td>
                                <td class="px-2 py-0.5 w-12 text-right text-slate-400">{{ $row['after_line'] ?? '' }}</td>
                                <td class="px-2 py-0.5 whitespace-pre">{{ $row['line'] }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div id="diff-side" class="hidden bg-gray-50 border border-gray-200 rounded overflow-auto max-h-[420px]">
                <table class="min-w-full text-xs font-mono">
                    <thead class="bg-slate-100 text-slate-600">
                        <tr>
                            <th class="px-2 py-1 text-left">Avant #</th>
                            <th class="px-2 py-1 text-left">Avant</th>
                            <th class="px-2 py-1 text-left">Après #</th>
                            <th class="px-2 py-1 text-left">Après</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($xmlDiffSideBySide as $row)
                            @php
                                $rowClass = match($row['type']) {
                                    'added' => 'bg-emerald-50',
                                    'removed' => 'bg-rose-50',
                                    'skipped' => 'bg-slate-100 text-slate-500',
                                    default => ''
                                };
                            @endphp
                            <tr class="{{ $rowClass }}">
                                <td class="px-2 py-0.5 w-12 text-right text-slate-400">{{ $row['before_line'] ?? '' }}</td>
                                <td class="px-2 py-0.5 whitespace-pre {{ $row['type'] === 'removed' ? 'text-rose-800' : 'text-slate-700' }}">{{ $row['before_text'] }}</td>
                                <td class="px-2 py-0.5 w-12 text-right text-slate-400">{{ $row['after_line'] ?? '' }}</td>
                                <td class="px-2 py-0.5 whitespace-pre {{ $row['type'] === 'added' ? 'text-emerald-800' : 'text-slate-700' }}">{{ $row['after_text'] }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        <div class="bg-white rounded-lg shadow p-6">
            <h4 class="text-md font-semibold text-gray-900 mb-3">SLD avant</h4>
            <pre class="text-xs bg-gray-50 border border-gray-200 rounded p-3 overflow-auto max-h-[320px]">{{ $prettyBeforeXml }}</pre>
        </div>

        <div class="bg-white rounded-lg shadow p-6">
            <h4 class="text-md font-semibold text-gray-900 mb-3">SLD apres</h4>
            <pre class="text-xs bg-gray-50 border border-gray-200 rounded p-3 overflow-auto max-h-[320px]">{{ $prettyAfterXml }}</pre>
        </div>

        <div class="bg-white rounded-lg shadow p-6">
            <h4 class="text-md font-semibold text-gray-900 mb-3">Historique des versions</h4>
            <div class="space-y-3">
                @forelse($versions as $version)
                    <div class="border border-gray-200 rounded p-3">
                        <div class="flex items-center justify-between">
                            <div class="text-sm text-gray-800">
                                Version <span class="font-semibold">{{ $version->version }}</span>
                                <span class="text-gray-500">- {{ $version->created_at?->format('d/m/Y H:i') }}</span>
                                <span class="ml-2 text-xs text-gray-500">hash: {{ $version->hash }}</span>
                            </div>
                            @can('gis_layers.update')
                                <form method="POST" action="{{ route('admin.styles.rollback', [$style, $version]) }}">
                                    @csrf
                                    <button class="text-sm text-amber-700 hover:text-amber-900">Rollback</button>
                                </form>
                            @endcan
                        </div>
                        @if(!empty($version->metadata))
                            <pre class="mt-2 text-xs text-gray-600 bg-gray-50 p-2 rounded">{{ json_encode($version->metadata, JSON_PRETTY_PRINT|JSON_UNESCAPED_UNICODE) }}</pre>
                        @endif
                    </div>
                @empty
                    <p class="text-sm text-gray-500">Aucune version enregistree.</p>
                @endforelse
            </div>

            <div class="mt-4">
                {{ $versions->links() }}
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        (function () {
            const unifiedBtn = document.querySelector('[data-diff-mode="unified"]');
            const sideBtn = document.querySelector('[data-diff-mode="side"]');
            const unified = document.getElementById('diff-unified');
            const side = document.getElementById('diff-side');
            if (!unifiedBtn || !sideBtn || !unified || !side) return;

            function activate(mode) {
                const showUnified = mode === 'unified';
                unified.classList.toggle('hidden', !showUnified);
                side.classList.toggle('hidden', showUnified);
                unifiedBtn.className = showUnified
                    ? 'px-3 py-1.5 rounded bg-slate-800 text-white text-xs'
                    : 'px-3 py-1.5 rounded bg-slate-100 text-slate-700 text-xs';
                sideBtn.className = !showUnified
                    ? 'px-3 py-1.5 rounded bg-slate-800 text-white text-xs'
                    : 'px-3 py-1.5 rounded bg-slate-100 text-slate-700 text-xs';
            }

            unifiedBtn.addEventListener('click', () => activate('unified'));
            sideBtn.addEventListener('click', () => activate('side'));

            const slider = document.getElementById('preview-slider-range');
            const overlay = document.getElementById('preview-after-overlay');
            const divider = document.getElementById('preview-divider');
            if (slider && overlay && divider) {
                const updateSlider = () => {
                    const pct = Number(slider.value);
                    overlay.style.width = `${pct}%`;
                    divider.style.left = `${pct}%`;
                };
                slider.addEventListener('input', updateSlider);
                updateSlider();
            }
        })();
    </script>
@endpush
