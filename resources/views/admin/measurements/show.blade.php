@extends('layouts.admin')

@section('title', 'Mesure')
@section('header', 'Detail mesure')

@section('content')
<div class="space-y-6">
    <div class="bg-white rounded-lg shadow p-6">
        <div class="flex items-start justify-between">
            <div>
                <h2 class="text-2xl font-bold text-gray-900">
                    {{ $measurement->parameter?->name ?? 'Mesure' }}
                </h2>
                <p class="text-sm text-gray-500 mt-1">
                    Station: {{ $measurement->station?->name ?? '-' }} | Dataset: {{ $measurement->dataset?->title ?? '-' }}
                </p>
            </div>
            <div class="flex items-center gap-2">
                <span class="px-3 py-1 text-sm rounded-full bg-gray-100 text-gray-800">
                    {{ $measurement->validation_status }}
                </span>
            </div>
        </div>

        <div class="mt-6 grid grid-cols-1 md:grid-cols-3 gap-6 text-sm text-gray-600">
            <div>
                <p class="text-gray-500">Valeur</p>
                <p class="text-lg font-semibold text-gray-900">
                    {{ number_format($measurement->value, 2) }} {{ $measurement->unit?->symbol ?? '' }}
                </p>
            </div>
            <div>
                <p class="text-gray-500">Date</p>
                <p class="text-lg font-semibold text-gray-900">{{ $measurement->measured_at?->format('d/m/Y H:i') }}</p>
            </div>
            <div>
                <p class="text-gray-500">Qualité</p>
                <p class="text-lg font-semibold text-gray-900">{{ $measurement->quality_flag ?? '-' }}</p>
            </div>
        </div>

        <div class="mt-6 flex flex-wrap gap-3">
            @can('update', $measurement)
                <a href="{{ route('admin.measurements.edit', $measurement) }}" class="inline-flex items-center px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition">
                    Modifier
                </a>
            @endcan
        </div>
    </div>

    <div class="bg-white rounded-lg shadow p-6">
        <h3 class="text-lg font-medium text-gray-900 mb-4">Informations</h3>
        <dl class="grid grid-cols-1 md:grid-cols-2 gap-4 text-sm text-gray-600">
            <div>
                <dt class="text-gray-500">Station</dt>
                <dd class="mt-1 text-gray-900">{{ $measurement->station?->name ?? '-' }}</dd>
            </div>
            <div>
                <dt class="text-gray-500">Dataset</dt>
                <dd class="mt-1 text-gray-900">{{ $measurement->dataset?->title ?? '-' }}</dd>
            </div>
            <div>
                <dt class="text-gray-500">Parametre</dt>
                <dd class="mt-1 text-gray-900">{{ $measurement->parameter?->name ?? '-' }}</dd>
            </div>
            <div>
                <dt class="text-gray-500">Unite</dt>
                <dd class="mt-1 text-gray-900">{{ $measurement->unit?->name ?? '-' }}</dd>
            </div>
        </dl>
    </div>
</div>
@endsection
