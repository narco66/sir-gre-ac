@extends('layouts.admin')

@section('title', 'Tableau de bord')
@section('header', 'Tableau de bord')

@section('content')
<div class="space-y-6">
    <!-- Stats Cards -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
        <!-- Datasets -->
        <div class="bg-white rounded-lg shadow p-6">
            <div class="flex items-center">
                <div class="p-3 rounded-full bg-blue-100 text-blue-600">
                    <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"></path>
                    </svg>
                </div>
                <div class="ml-4">
                    <p class="text-sm font-medium text-gray-500">Datasets</p>
                    <p class="text-2xl font-semibold text-gray-900">{{ number_format($stats['datasets']['total']) }}</p>
                    <p class="text-xs text-gray-500">
                        <span class="text-green-600">{{ $stats['datasets']['published'] }} publiés</span> |
                        <span class="text-yellow-600">{{ $stats['datasets']['pending'] }} en attente</span>
                    </p>
                </div>
            </div>
        </div>

        <!-- Stations -->
        <div class="bg-white rounded-lg shadow p-6">
            <div class="flex items-center">
                <div class="p-3 rounded-full bg-green-100 text-green-600">
                    <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path>
                    </svg>
                </div>
                <div class="ml-4">
                    <p class="text-sm font-medium text-gray-500">Stations</p>
                    <p class="text-2xl font-semibold text-gray-900">{{ number_format($stats['stations']['total']) }}</p>
                    <p class="text-xs text-green-600">{{ $stats['stations']['active'] }} actives</p>
                </div>
            </div>
        </div>

        <!-- Mesures -->
        <div class="bg-white rounded-lg shadow p-6">
            <div class="flex items-center">
                <div class="p-3 rounded-full bg-purple-100 text-purple-600">
                    <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path>
                    </svg>
                </div>
                <div class="ml-4">
                    <p class="text-sm font-medium text-gray-500">Mesures</p>
                    <p class="text-2xl font-semibold text-gray-900">{{ number_format($stats['measurements']['total']) }}</p>
                    <p class="text-xs text-gray-500">{{ number_format($stats['measurements']['this_month']) }} ce mois</p>
                </div>
            </div>
        </div>

        <!-- Qualité -->
        <div class="bg-white rounded-lg shadow p-6">
            <div class="flex items-center">
                <div class="p-3 rounded-full bg-yellow-100 text-yellow-600">
                    <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                </div>
                <div class="ml-4">
                    <p class="text-sm font-medium text-gray-500">Qualité moyenne</p>
                    <p class="text-2xl font-semibold text-gray-900">{{ $avgQuality ? number_format($avgQuality, 1) . '%' : 'N/A' }}</p>
                    <p class="text-xs text-gray-500">Score des datasets publiés</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Two Column Layout -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <!-- Imports récents -->
        <div class="bg-white rounded-lg shadow">
            <div class="px-6 py-4 border-b">
                <h3 class="text-lg font-medium text-gray-900">Imports récents</h3>
            </div>
            <div class="p-6">
                @if($recentImports->isEmpty())
                    <p class="text-gray-500 text-center py-4">Aucun import récent</p>
                @else
                    <ul class="divide-y">
                        @foreach($recentImports as $import)
                            <li class="py-3">
                                <div class="flex items-center justify-between">
                                    <div>
                                        <p class="text-sm font-medium text-gray-900">
                                            {{ $import->dataset?->title ?? 'Dataset supprimé' }}
                                        </p>
                                        <p class="text-xs text-gray-500">
                                            Par {{ $import->triggeredBy?->name ?? 'Système' }} -
                                            {{ $import->created_at->diffForHumans() }}
                                        </p>
                                    </div>
                                    <span class="px-2 py-1 text-xs rounded-full
                                        @if($import->status->value === 'success') bg-green-100 text-green-800
                                        @elseif($import->status->value === 'failed') bg-red-100 text-red-800
                                        @elseif($import->status->value === 'processing') bg-blue-100 text-blue-800
                                        @else bg-gray-100 text-gray-800
                                        @endif">
                                        {{ $import->status->label() }}
                                    </span>
                                </div>
                            </li>
                        @endforeach
                    </ul>
                @endif
            </div>
        </div>

        <!-- Couverture par pays -->
        <div class="bg-white rounded-lg shadow">
            <div class="px-6 py-4 border-b">
                <h3 class="text-lg font-medium text-gray-900">Datasets par pays</h3>
            </div>
            <div class="p-6">
                @if($datasetsByCountry->isEmpty())
                    <p class="text-gray-500 text-center py-4">Aucune donnée</p>
                @else
                    <ul class="space-y-3">
                        @foreach($datasetsByCountry as $country => $count)
                            <li class="flex items-center justify-between">
                                <span class="text-sm text-gray-700">{{ $country }}</span>
                                <div class="flex items-center">
                                    <div class="w-32 bg-gray-200 rounded-full h-2 mr-2">
                                        <div class="bg-blue-600 h-2 rounded-full" style="width: {{ min(100, ($count / $datasetsByCountry->max()) * 100) }}%"></div>
                                    </div>
                                    <span class="text-sm font-medium text-gray-900">{{ $count }}</span>
                                </div>
                            </li>
                        @endforeach
                    </ul>
                @endif
            </div>
        </div>
    </div>

    <!-- Quick Actions -->
    <div class="bg-white rounded-lg shadow p-6">
        <h3 class="text-lg font-medium text-gray-900 mb-4">Actions rapides</h3>
        <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
            @can('create', \App\Models\Dataset::class)
            <a href="{{ route('admin.datasets.create') }}" class="flex flex-col items-center p-4 border rounded-lg hover:bg-gray-50 transition">
                <svg class="w-8 h-8 text-blue-600 mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
                </svg>
                <span class="text-sm text-gray-700">Nouveau dataset</span>
            </a>
            @endcan

            @can('create', \App\Models\Station::class)
            <a href="{{ route('admin.stations.create') }}" class="flex flex-col items-center p-4 border rounded-lg hover:bg-gray-50 transition">
                <svg class="w-8 h-8 text-green-600 mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path>
                </svg>
                <span class="text-sm text-gray-700">Nouvelle station</span>
            </a>
            @endcan

            <a href="#" class="flex flex-col items-center p-4 border rounded-lg hover:bg-gray-50 transition">
                <svg class="w-8 h-8 text-purple-600 mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12"></path>
                </svg>
                <span class="text-sm text-gray-700">Importer des données</span>
            </a>

            <a href="#" class="flex flex-col items-center p-4 border rounded-lg hover:bg-gray-50 transition">
                <svg class="w-8 h-8 text-yellow-600 mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                </svg>
                <span class="text-sm text-gray-700">Voir les rapports</span>
            </a>
        </div>
    </div>
</div>
@endsection
