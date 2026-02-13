@extends('layouts.admin')

@section('title', 'Infrastructure')
@section('header', 'Detail infrastructure')

@section('content')
<div class="space-y-6">
    <div class="bg-white rounded-lg shadow p-6">
        <div class="flex items-start justify-between">
            <div>
                <h2 class="text-2xl font-bold text-gray-900">{{ $infrastructure->name }}</h2>
                <p class="text-sm text-gray-500 mt-1">{{ $infrastructure->code }}</p>
            </div>
            <div class="flex items-center gap-2">
                <span class="px-3 py-1 text-sm rounded-full bg-gray-100 text-gray-800">
                    {{ ucfirst(str_replace('_', ' ', $infrastructure->type)) }}
                </span>
                <span class="px-3 py-1 text-sm rounded-full bg-gray-100 text-gray-800">
                    {{ $infrastructure->status ?? 'unknown' }}
                </span>
            </div>
        </div>

        @if($infrastructure->description)
            <p class="mt-4 text-gray-600">{{ $infrastructure->description }}</p>
        @endif

        <div class="mt-6 flex flex-wrap gap-3">
            @can('update', $infrastructure)
                <a href="{{ route('admin.infrastructures.edit', $infrastructure) }}" class="inline-flex items-center px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition">
                    Modifier
                </a>
            @endcan
            @can('export', $infrastructure)
                <a href="{{ route('admin.infrastructures.export', $infrastructure) }}" class="inline-flex items-center px-4 py-2 bg-gray-600 text-white rounded-lg hover:bg-gray-700 transition">
                    Exporter GeoJSON
                </a>
            @endcan
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <div class="lg:col-span-2 space-y-6">
            <div class="bg-white rounded-lg shadow p-6">
                <h3 class="text-lg font-medium text-gray-900 mb-4">Localisation</h3>
                <dl class="grid grid-cols-1 md:grid-cols-2 gap-4 text-sm text-gray-600">
                    <div>
                        <dt class="text-gray-500">Pays</dt>
                        <dd class="mt-1 text-gray-900">{{ $infrastructure->country?->name ?? '-' }}</dd>
                    </div>
                    <div>
                        <dt class="text-gray-500">Bassin</dt>
                        <dd class="mt-1 text-gray-900">{{ $infrastructure->basin?->name ?? '-' }}</dd>
                    </div>
                    <div>
                        <dt class="text-gray-500">Latitude</dt>
                        <dd class="mt-1 text-gray-900">{{ $infrastructure->latitude ?? '-' }}</dd>
                    </div>
                    <div>
                        <dt class="text-gray-500">Longitude</dt>
                        <dd class="mt-1 text-gray-900">{{ $infrastructure->longitude ?? '-' }}</dd>
                    </div>
                </dl>
            </div>

            <div class="bg-white rounded-lg shadow p-6">
                <h3 class="text-lg font-medium text-gray-900 mb-4">Capacite et exploitation</h3>
                <dl class="grid grid-cols-1 md:grid-cols-2 gap-4 text-sm text-gray-600">
                    <div>
                        <dt class="text-gray-500">Capacite</dt>
                        <dd class="mt-1 text-gray-900">
                            @if($infrastructure->capacity)
                                {{ number_format($infrastructure->capacity, 2) }} {{ $infrastructure->capacity_unit ?? '' }}
                            @else
                                -
                            @endif
                        </dd>
                    </div>
                    <div>
                        <dt class="text-gray-500">Mise en service</dt>
                        <dd class="mt-1 text-gray-900">{{ $infrastructure->year_commissioned ?? '-' }}</dd>
                    </div>
                    <div>
                        <dt class="text-gray-500">Operateur</dt>
                        <dd class="mt-1 text-gray-900">{{ $infrastructure->operator ?? '-' }}</dd>
                    </div>
                    <div>
                        <dt class="text-gray-500">Proprietaire</dt>
                        <dd class="mt-1 text-gray-900">{{ $infrastructure->owner ?? '-' }}</dd>
                    </div>
                </dl>
            </div>
        </div>

        <div class="space-y-6">
            <div class="bg-white rounded-lg shadow p-6">
                <h3 class="text-lg font-medium text-gray-900 mb-4">Institution</h3>
                <p class="text-sm text-gray-600">{{ $infrastructure->institution?->name ?? '-' }}</p>
            </div>

            <div class="bg-white rounded-lg shadow p-6">
                <h3 class="text-lg font-medium text-gray-900 mb-4">Meta</h3>
                <p class="text-sm text-gray-600">Cree le {{ $infrastructure->created_at?->format('d/m/Y H:i') }}</p>
                <p class="text-sm text-gray-600">Modifie le {{ $infrastructure->updated_at?->format('d/m/Y H:i') }}</p>
            </div>
        </div>
    </div>
</div>
@endsection
