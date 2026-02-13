@extends('layouts.admin')

@section('title', $dataset->title)
@section('header', 'Détails du Dataset')

@section('content')
<div class="space-y-6">
    <!-- Header -->
    <div class="bg-white rounded-lg shadow p-6">
        <div class="flex items-start justify-between">
            <div>
                <h2 class="text-2xl font-bold text-gray-900">{{ $dataset->title }}</h2>
                <p class="text-sm text-gray-500 mt-1">{{ $dataset->code }}</p>
            </div>
            <div class="flex items-center space-x-3">
                <span class="px-3 py-1 text-sm rounded-full bg-{{ $dataset->status->color() }}-100 text-{{ $dataset->status->color() }}-800">
                    {{ $dataset->status->label() }}
                </span>
                <span class="px-3 py-1 text-sm rounded-full bg-{{ $dataset->classification->color() }}-100 text-{{ $dataset->classification->color() }}-800">
                    {{ $dataset->classification->label() }}
                </span>
            </div>
        </div>

        @if($dataset->description)
            <p class="mt-4 text-gray-600">{{ $dataset->description }}</p>
        @endif

        <div class="mt-6 flex flex-wrap gap-3">
            @can('update', $dataset)
                <a href="{{ route('admin.datasets.edit', $dataset) }}" class="inline-flex items-center px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition">
                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                    </svg>
                    Modifier
                </a>
            @endcan

            @can('submit', $dataset)
                <form method="POST" action="{{ route('admin.datasets.submit', $dataset) }}" class="inline">
                    @csrf
                    <button type="submit" class="inline-flex items-center px-4 py-2 bg-yellow-600 text-white rounded-lg hover:bg-yellow-700 transition">
                        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                        </svg>
                        Soumettre pour validation
                    </button>
                </form>
                <a href="{{ route('admin.datasets.submit.get', $dataset) }}" class="inline-flex items-center px-4 py-2 bg-yellow-100 text-yellow-800 rounded-lg hover:bg-yellow-200 transition">
                    Soumettre (GET)
                </a>
            @endcan

            @can('validate', $dataset)
                <form method="POST" action="{{ route('admin.datasets.validate', $dataset) }}" class="inline">
                    @csrf
                    <button type="submit" class="inline-flex items-center px-4 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700 transition">
                        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                        </svg>
                        Valider
                    </button>
                </form>
            @endcan

            @can('publish', $dataset)
                <form method="POST" action="{{ route('admin.datasets.publish', $dataset) }}" class="inline">
                    @csrf
                    <button type="submit" class="inline-flex items-center px-4 py-2 bg-purple-600 text-white rounded-lg hover:bg-purple-700 transition">
                        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path>
                        </svg>
                        Publier
                    </button>
                </form>
            @endcan

            @can('export', $dataset)
                <a href="{{ route('admin.datasets.export', $dataset) }}" class="inline-flex items-center px-4 py-2 bg-gray-600 text-white rounded-lg hover:bg-gray-700 transition">
                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"></path>
                    </svg>
                    Exporter
                </a>
            @endcan
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Main Info -->
        <div class="lg:col-span-2 space-y-6">
            <!-- Statistics -->
            <div class="bg-white rounded-lg shadow p-6">
                <h3 class="text-lg font-medium text-gray-900 mb-4">Statistiques</h3>
                <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
                    <div class="text-center p-4 bg-gray-50 rounded-lg">
                        <p class="text-2xl font-bold text-blue-600">{{ number_format($dataset->measurements_count ?? 0) }}</p>
                        <p class="text-sm text-gray-500">Mesures</p>
                    </div>
                    <div class="text-center p-4 bg-gray-50 rounded-lg">
                        <p class="text-2xl font-bold text-green-600">{{ number_format($dataset->stations_count ?? 0) }}</p>
                        <p class="text-sm text-gray-500">Stations</p>
                    </div>
                    <div class="text-center p-4 bg-gray-50 rounded-lg">
                        @if($dataset->quality_score)
                            <p class="text-2xl font-bold @if($dataset->quality_score >= 75) text-green-600 @elseif($dataset->quality_score >= 50) text-yellow-600 @else text-red-600 @endif">
                                {{ number_format($dataset->quality_score, 0) }}%
                            </p>
                        @else
                            <p class="text-2xl font-bold text-gray-400">-</p>
                        @endif
                        <p class="text-sm text-gray-500">Qualité</p>
                    </div>
                    <div class="text-center p-4 bg-gray-50 rounded-lg">
                        <p class="text-2xl font-bold text-purple-600">{{ $dataset->version ?? 1 }}</p>
                        <p class="text-sm text-gray-500">Version</p>
                    </div>
                </div>
            </div>

            <!-- Measurements -->
            <div class="bg-white rounded-lg shadow">
                <div class="p-6 border-b">
                    <div class="flex items-center justify-between">
                        <h3 class="text-lg font-medium text-gray-900">Mesures récentes</h3>
                        <a href="{{ route('admin.measurements.index', ['dataset_id' => $dataset->id]) }}" class="text-sm text-blue-600 hover:text-blue-800">
                            Voir toutes →
                        </a>
                    </div>
                </div>
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Station</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Paramètre</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Valeur</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Date</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200">
                            @forelse($dataset->measurements()->with(['station', 'parameter', 'unit'])->latest('measured_at')->limit(5)->get() as $measurement)
                                <tr>
                                    <td class="px-6 py-4 text-sm text-gray-900">{{ $measurement->station?->name ?? '-' }}</td>
                                    <td class="px-6 py-4 text-sm text-gray-500">{{ $measurement->parameter?->name ?? '-' }}</td>
                                    <td class="px-6 py-4 text-sm font-medium text-gray-900">
                                        {{ number_format($measurement->value, 2) }} {{ $measurement->unit?->symbol ?? '' }}
                                    </td>
                                    <td class="px-6 py-4 text-sm text-gray-500">{{ $measurement->measured_at->format('d/m/Y H:i') }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="px-6 py-8 text-center text-gray-500">
                                        Aucune mesure enregistrée
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Import History -->
            <div class="bg-white rounded-lg shadow">
                <div class="p-6 border-b">
                    <div class="flex items-center justify-between">
                        <h3 class="text-lg font-medium text-gray-900">Historique des imports</h3>
                        @can('create', \App\Models\ImportBatch::class)
                            <a href="{{ route('admin.imports.create', ['dataset_id' => $dataset->id]) }}" class="text-sm text-blue-600 hover:text-blue-800">
                                Nouvel import →
                            </a>
                        @endcan
                    </div>
                </div>
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Date</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Utilisateur</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Statut</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Lignes</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200">
                            @forelse($dataset->importBatches()->with('triggeredBy')->latest()->limit(5)->get() as $import)
                                <tr>
                                    <td class="px-6 py-4 text-sm text-gray-900">{{ $import->created_at->format('d/m/Y H:i') }}</td>
                                    <td class="px-6 py-4 text-sm text-gray-500">{{ $import->triggeredBy?->name ?? 'Système' }}</td>
                                    <td class="px-6 py-4">
                                        <span class="px-2 py-1 text-xs rounded-full bg-{{ $import->status->color() }}-100 text-{{ $import->status->color() }}-800">
                                            {{ $import->status->label() }}
                                        </span>
                                    </td>
                                    <td class="px-6 py-4 text-sm text-gray-500">
                                        {{ number_format($import->rows_processed) }} / {{ number_format($import->rows_total) }}
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="px-6 py-8 text-center text-gray-500">
                                        Aucun import effectué
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- Sidebar -->
        <div class="space-y-6">
            <!-- Metadata -->
            <div class="bg-white rounded-lg shadow p-6">
                <h3 class="text-lg font-medium text-gray-900 mb-4">Métadonnées</h3>
                <dl class="space-y-4">
                    <div>
                        <dt class="text-sm font-medium text-gray-500">Institution</dt>
                        <dd class="mt-1 text-sm text-gray-900">{{ $dataset->institution?->name ?? '-' }}</dd>
                    </div>
                    <div>
                        <dt class="text-sm font-medium text-gray-500">Source</dt>
                        <dd class="mt-1 text-sm text-gray-900">{{ $dataset->source ?? '-' }}</dd>
                    </div>
                    <div>
                        <dt class="text-sm font-medium text-gray-500">Licence</dt>
                        <dd class="mt-1 text-sm text-gray-900">{{ $dataset->license ?? 'Non spécifiée' }}</dd>
                    </div>
                    <div>
                        <dt class="text-sm font-medium text-gray-500">Couverture temporelle</dt>
                        <dd class="mt-1 text-sm text-gray-900">
                            @if($dataset->temporal_start || $dataset->temporal_end)
                                {{ $dataset->temporal_start?->format('d/m/Y') ?? '...' }}
                                -
                                {{ $dataset->temporal_end?->format('d/m/Y') ?? '...' }}
                            @else
                                Non définie
                            @endif
                        </dd>
                    </div>
                    @if($dataset->keywords)
                        <div>
                            <dt class="text-sm font-medium text-gray-500">Mots-clés</dt>
                            <dd class="mt-1">
                                <div class="flex flex-wrap gap-1">
                                    @foreach((array) $dataset->keywords as $keyword)
                                        <span class="px-2 py-1 text-xs bg-gray-100 text-gray-700 rounded">{{ $keyword }}</span>
                                    @endforeach
                                </div>
                            </dd>
                        </div>
                    @endif
                </dl>
            </div>

            <!-- Dates -->
            <div class="bg-white rounded-lg shadow p-6">
                <h3 class="text-lg font-medium text-gray-900 mb-4">Dates</h3>
                <dl class="space-y-4">
                    <div>
                        <dt class="text-sm font-medium text-gray-500">Créé le</dt>
                        <dd class="mt-1 text-sm text-gray-900">{{ $dataset->created_at->format('d/m/Y H:i') }}</dd>
                    </div>
                    <div>
                        <dt class="text-sm font-medium text-gray-500">Modifié le</dt>
                        <dd class="mt-1 text-sm text-gray-900">{{ $dataset->updated_at->format('d/m/Y H:i') }}</dd>
                    </div>
                    @if($dataset->published_at)
                        <div>
                            <dt class="text-sm font-medium text-gray-500">Publié le</dt>
                            <dd class="mt-1 text-sm text-gray-900">{{ $dataset->published_at->format('d/m/Y H:i') }}</dd>
                        </div>
                    @endif
                </dl>
            </div>

            <!-- Quality Issues -->
            @if($dataset->qualityIssues()->count() > 0)
                <div class="bg-white rounded-lg shadow p-6">
                    <h3 class="text-lg font-medium text-gray-900 mb-4">Problèmes de qualité</h3>
                    <ul class="space-y-2">
                        @foreach($dataset->qualityIssues()->with('rule')->limit(5)->get() as $issue)
                            <li class="flex items-start space-x-2">
                                <span class="flex-shrink-0 w-2 h-2 mt-2 rounded-full bg-{{ $issue->severity === 'critical' ? 'red' : ($issue->severity === 'warning' ? 'yellow' : 'blue') }}-500"></span>
                                <span class="text-sm text-gray-600">{{ $issue->rule?->name ?? $issue->message }}</span>
                            </li>
                        @endforeach
                    </ul>
                    <a href="{{ route('admin.datasets.quality', $dataset) }}" class="mt-4 block text-sm text-blue-600 hover:text-blue-800">
                        Voir tous les problèmes →
                    </a>
                </div>
            @endif
        </div>
    </div>
</div>
@endsection
