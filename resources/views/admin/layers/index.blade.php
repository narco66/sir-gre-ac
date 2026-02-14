@extends('layouts.admin')

@section('title', 'Catalogue des couches')
@section('header', 'Catalogue des couches SIG')

@section('content')
    <div class="space-y-6">
        <div class="bg-white rounded-xl shadow-sm border border-slate-200 p-4">
            <div class="flex flex-col md:flex-row gap-3 md:items-center md:justify-between">
                <form method="GET" class="flex items-center gap-3 w-full">
                    <input
                        type="text"
                        name="q"
                        value="{{ request('q') }}"
                        placeholder="Rechercher une couche..."
                        class="w-full rounded-lg border-slate-300 focus:ring-blue-500 focus:border-blue-500"
                    >
                    <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700">Filtrer</button>
                </form>
                <a href="{{ route('admin.layers.zoom-switch') }}" class="px-4 py-2 bg-slate-700 text-white rounded-lg hover:bg-slate-800 text-center">
                    Bascule zoom
                </a>
            </div>
        </div>

        <div class="bg-white rounded-xl shadow-sm border border-slate-200 overflow-hidden">
            <table class="min-w-full divide-y divide-slate-200">
                <thead class="bg-slate-50">
                    <tr>
                        <th class="px-4 py-3 text-left text-xs font-semibold text-slate-600 uppercase">Couche</th>
                        <th class="px-4 py-3 text-left text-xs font-semibold text-slate-600 uppercase">Dataset</th>
                        <th class="px-4 py-3 text-left text-xs font-semibold text-slate-600 uppercase">Services</th>
                        <th class="px-4 py-3 text-left text-xs font-semibold text-slate-600 uppercase">Style</th>
                        <th class="px-4 py-3 text-left text-xs font-semibold text-slate-600 uppercase">Zoom source</th>
                        <th class="px-4 py-3 text-left text-xs font-semibold text-slate-600 uppercase">Derniere sync</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($layers as $layer)
                        <tr>
                            <td class="px-4 py-3 text-sm text-slate-900">
                                <div class="font-medium">{{ $layer->name }}</div>
                                <div class="text-slate-500">{{ $layer->full_layer_name }}</div>
                            </td>
                            <td class="px-4 py-3 text-sm text-slate-700">{{ $layer->dataset?->title ?? '-' }}</td>
                            <td class="px-4 py-3 text-sm text-slate-700">
                                {{ $layer->wms_enabled ? 'WMS ' : '' }}
                                {{ $layer->wfs_enabled ? 'WFS ' : '' }}
                                {{ $layer->wcs_enabled ? 'WCS' : '' }}
                            </td>
                            <td class="px-4 py-3 text-sm text-slate-700">{{ $layer->style_name ?? '-' }}</td>
                            <td class="px-4 py-3 text-sm">
                                @if(!empty(($layer->metadata ?? [])['zoom_sources']))
                                    <span class="px-2 py-1 text-xs rounded bg-indigo-100 text-indigo-800">Profil custom</span>
                                @else
                                    <span class="px-2 py-1 text-xs rounded bg-slate-100 text-slate-700">Profil defaut</span>
                                @endif
                            </td>
                            <td class="px-4 py-3 text-sm text-slate-700">{{ $layer->last_synced_at?->format('d/m/Y H:i') ?? '-' }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-4 py-8 text-center text-sm text-slate-500">Aucune couche active.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{ $layers->links() }}
    </div>
@endsection
