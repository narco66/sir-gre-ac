@extends('layouts.admin')

@section('title', 'Bascule zoom')
@section('header', 'Bascule source par zoom')

@section('content')
    <div class="space-y-6">
        <div class="bg-white rounded-xl shadow-sm border border-slate-200 p-4">
            <form method="GET" class="grid grid-cols-1 md:grid-cols-4 gap-3 items-end">
                <div class="md:col-span-3">
                    <label for="layer_id" class="block text-sm font-medium text-slate-700 mb-1">Couche</label>
                    <select id="layer_id" name="layer_id" class="w-full rounded-lg border-slate-300 focus:ring-blue-500 focus:border-blue-500">
                        @foreach($layers as $layer)
                            <option value="{{ $layer->id }}" {{ (string) optional($selectedLayer)->id === (string) $layer->id ? 'selected' : '' }}>
                                {{ $layer->name }} ({{ $layer->source_table }})
                            </option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <button type="submit" class="w-full px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700">Analyser</button>
                </div>
            </form>
        </div>

        @if(!$selectedLayer)
            <div class="bg-white rounded-xl shadow-sm border border-slate-200 p-6 text-sm text-slate-600">
                Aucune couche active disponible.
            </div>
        @else
            <div class="bg-white rounded-xl shadow-sm border border-slate-200 p-6">
                <h3 class="text-lg font-semibold text-slate-900">{{ $selectedLayer->name }}</h3>
                <p class="text-sm text-slate-500 mt-1">
                    Source de base: <span class="font-mono">{{ $selectedLayer->source_table }}</span>
                    <span class="mx-2">|</span>
                    Geometrie: <span class="font-mono">{{ $selectedLayer->geometry_column }}</span>
                </p>
            </div>

            <div class="bg-white rounded-xl shadow-sm border border-slate-200 overflow-hidden">
                <table class="min-w-full divide-y divide-slate-200">
                    <thead class="bg-slate-50">
                        <tr>
                            <th class="px-4 py-3 text-left text-xs font-semibold text-slate-600 uppercase">Zoom</th>
                            <th class="px-4 py-3 text-left text-xs font-semibold text-slate-600 uppercase">Source retenue</th>
                            <th class="px-4 py-3 text-left text-xs font-semibold text-slate-600 uppercase">Mode</th>
                            <th class="px-4 py-3 text-left text-xs font-semibold text-slate-600 uppercase">Règle</th>
                            <th class="px-4 py-3 text-left text-xs font-semibold text-slate-600 uppercase">API</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @foreach($zoomLevels as $zoom)
                            @php $resolved = $resolvedByZoom[$zoom] ?? null; @endphp
                            <tr>
                                <td class="px-4 py-3 text-sm font-semibold text-slate-800">z{{ $zoom }}</td>
                                <td class="px-4 py-3 text-sm text-slate-700 font-mono">{{ $resolved['source_table'] ?? '-' }}</td>
                                <td class="px-4 py-3 text-sm">
                                    @if(($resolved['mode'] ?? null) === 'materialized_view')
                                        <span class="px-2 py-1 text-xs rounded bg-emerald-100 text-emerald-800">Vue matérialisée</span>
                                    @else
                                        <span class="px-2 py-1 text-xs rounded bg-slate-100 text-slate-700">Table</span>
                                    @endif
                                </td>
                                <td class="px-4 py-3 text-sm text-slate-700">
                                    @if($resolved)
                                        {{ $resolved['matched_rule']['min_zoom'] }}..{{ $resolved['matched_rule']['max_zoom'] }}
                                        <span class="text-slate-500">({{ $resolved['strategy'] }})</span>
                                    @else
                                        -
                                    @endif
                                </td>
                                <td class="px-4 py-3 text-sm text-slate-700">
                                    @if($selectedLayer)
                                        <a
                                            href="{{ url('/api/v1/gis-layers/'.$selectedLayer->id.'/zoom-source?zoom='.$zoom) }}"
                                            target="_blank"
                                            class="text-blue-700 hover:text-blue-900"
                                        >
                                            Tester JSON
                                        </a>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>
@endsection
