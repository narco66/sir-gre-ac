@extends('layouts.admin')

@section('title', $layer->name)
@section('header', $layer->name)

@section('content')
<div class="space-y-6">
    <!-- Actions -->
    <div class="flex items-center justify-between">
        <a href="{{ route('admin.gis-layers.index') }}" class="inline-flex items-center text-gray-600 hover:text-gray-800">
            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
            </svg>
            Retour à la liste
        </a>

        <div class="flex items-center space-x-3">
            @can('sync', $layer)
            <form action="{{ route('admin.gis-layers.sync', $layer) }}" method="POST" class="inline">
                @csrf
                <button type="submit" class="inline-flex items-center px-4 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700 transition">
                    <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"></path>
                    </svg>
                    Synchroniser GeoServer
                </button>
            </form>
            @endcan

            @can('update', $layer)
            <a href="{{ route('admin.gis-layers.edit', $layer) }}" class="inline-flex items-center px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition">
                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                </svg>
                Modifier
            </a>
            @endcan

            @can('delete', $layer)
            <form action="{{ route('admin.gis-layers.destroy', $layer) }}" method="POST" class="inline"
                onsubmit="return confirm('Êtes-vous sûr de vouloir supprimer cette couche ?')">
                @csrf
                @method('DELETE')
                <button type="submit" class="inline-flex items-center px-4 py-2 bg-red-600 text-white rounded-lg hover:bg-red-700 transition">
                    <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                    </svg>
                    Supprimer
                </button>
            </form>
            @endcan
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Main info -->
        <div class="lg:col-span-2 space-y-6">
            <div class="bg-white rounded-lg shadow p-6">
                <h3 class="text-lg font-medium text-gray-900 border-b pb-3 mb-4">Informations générales</h3>

                <dl class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <dt class="text-sm font-medium text-gray-500">Nom</dt>
                        <dd class="mt-1 text-sm text-gray-900">{{ $layer->name }}</dd>
                    </div>
                    <div>
                        <dt class="text-sm font-medium text-gray-500">Nom technique</dt>
                        <dd class="mt-1 text-sm text-gray-900 font-mono">{{ $layer->layer_name }}</dd>
                    </div>
                    <div>
                        <dt class="text-sm font-medium text-gray-500">Type</dt>
                        <dd class="mt-1">
                            <span class="px-2 py-1 text-xs rounded-full bg-gray-100 text-gray-800">
                                {{ strtoupper($layer->layer_type) }}
                            </span>
                        </dd>
                    </div>
                    <div>
                        <dt class="text-sm font-medium text-gray-500">Classification</dt>
                        <dd class="mt-1">
                            <span class="px-2 py-1 text-xs rounded-full bg-{{ $layer->classification->color() }}-100 text-{{ $layer->classification->color() }}-800">
                                {{ $layer->classification->label() }}
                            </span>
                        </dd>
                    </div>
                    <div class="md:col-span-2">
                        <dt class="text-sm font-medium text-gray-500">Description</dt>
                        <dd class="mt-1 text-sm text-gray-900">{{ $layer->description ?: '-' }}</dd>
                    </div>
                    @if($layer->dataset)
                    <div class="md:col-span-2">
                        <dt class="text-sm font-medium text-gray-500">Dataset associé</dt>
                        <dd class="mt-1 text-sm">
                            <a href="{{ route('admin.datasets.show', $layer->dataset) }}" class="text-blue-600 hover:text-blue-800">
                                {{ $layer->dataset->title }}
                            </a>
                        </dd>
                    </div>
                    @endif
                </dl>
            </div>

            <div class="bg-white rounded-lg shadow p-6">
                <h3 class="text-lg font-medium text-gray-900 border-b pb-3 mb-4">Configuration technique</h3>

                <dl class="grid grid-cols-1 md:grid-cols-3 gap-4">
                    <div>
                        <dt class="text-sm font-medium text-gray-500">Type de géométrie</dt>
                        <dd class="mt-1 text-sm text-gray-900">{{ $layer->geometry_type ?: '-' }}</dd>
                    </div>
                    <div>
                        <dt class="text-sm font-medium text-gray-500">SRID</dt>
                        <dd class="mt-1 text-sm text-gray-900 font-mono">{{ $layer->srid ?: '-' }}</dd>
                    </div>
                    <div>
                        <dt class="text-sm font-medium text-gray-500">Style GeoServer</dt>
                        <dd class="mt-1 text-sm text-gray-900 font-mono">{{ $layer->style_name ?: '-' }}</dd>
                    </div>
                    <div>
                        <dt class="text-sm font-medium text-gray-500">Zoom min</dt>
                        <dd class="mt-1 text-sm text-gray-900">{{ $layer->min_zoom ?? '-' }}</dd>
                    </div>
                    <div>
                        <dt class="text-sm font-medium text-gray-500">Zoom max</dt>
                        <dd class="mt-1 text-sm text-gray-900">{{ $layer->max_zoom ?? '-' }}</dd>
                    </div>
                    <div>
                        <dt class="text-sm font-medium text-gray-500">Interrogeable</dt>
                        <dd class="mt-1">
                            @if($layer->is_queryable)
                                <span class="text-green-600">Oui</span>
                            @else
                                <span class="text-gray-500">Non</span>
                            @endif
                        </dd>
                    </div>
                </dl>
            </div>

            @if($geoServerInfo)
            <div class="bg-white rounded-lg shadow p-6">
                <h3 class="text-lg font-medium text-gray-900 border-b pb-3 mb-4">Informations GeoServer</h3>
                <pre class="text-xs bg-gray-50 p-4 rounded overflow-x-auto">{{ json_encode($geoServerInfo, JSON_PRETTY_PRINT) }}</pre>
            </div>
            @endif
        </div>

        <!-- Sidebar -->
        <div class="space-y-6">
            <div class="bg-white rounded-lg shadow p-6">
                <h3 class="text-lg font-medium text-gray-900 border-b pb-3 mb-4">Statut</h3>

                <div class="space-y-4">
                    <div class="flex items-center justify-between">
                        <span class="text-sm text-gray-500">Couche active</span>
                        @if($layer->is_active)
                            <span class="px-2 py-1 text-xs rounded-full bg-green-100 text-green-800">Oui</span>
                        @else
                            <span class="px-2 py-1 text-xs rounded-full bg-red-100 text-red-800">Non</span>
                        @endif
                    </div>
                    <div class="flex items-center justify-between">
                        <span class="text-sm text-gray-500">Publiée sur GeoServer</span>
                        @if($layer->geoserver_published)
                            <span class="px-2 py-1 text-xs rounded-full bg-green-100 text-green-800">Oui</span>
                        @else
                            <span class="px-2 py-1 text-xs rounded-full bg-gray-100 text-gray-600">Non</span>
                        @endif
                    </div>
                    @if($layer->geoserver_synced_at)
                    <div class="flex items-center justify-between">
                        <span class="text-sm text-gray-500">Dernière sync</span>
                        <span class="text-sm text-gray-900">{{ $layer->geoserver_synced_at->format('d/m/Y H:i') }}</span>
                    </div>
                    @endif
                </div>
            </div>

            <div class="bg-white rounded-lg shadow p-6">
                <h3 class="text-lg font-medium text-gray-900 border-b pb-3 mb-4">Métadonnées</h3>

                <div class="space-y-3 text-sm">
                    <div class="flex justify-between">
                        <span class="text-gray-500">Créé le</span>
                        <span class="text-gray-900">{{ $layer->created_at->format('d/m/Y H:i') }}</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-gray-500">Modifié le</span>
                        <span class="text-gray-900">{{ $layer->updated_at->format('d/m/Y H:i') }}</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
