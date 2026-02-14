@extends('layouts.admin')

@section('title', $institution->name)
@section('header', $institution->short_name ?? $institution->name)

@section('content')
<div class="space-y-6">
    <div class="flex items-center justify-between">
        <a href="{{ route('admin.settings.institutions.index') }}" class="inline-flex items-center text-gray-600 hover:text-gray-800">
            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
            </svg>
            Retour à la liste
        </a>

        <div class="flex items-center space-x-3">
            <a href="{{ route('admin.settings.institution-partners.index', ['institution_id' => $institution->id]) }}" class="inline-flex items-center px-4 py-2 bg-slate-700 text-white rounded-lg hover:bg-slate-800 transition">
                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5V4h-5M2 20h5V4H2m6 16h8M8 12h8M8 8h8"></path>
                </svg>
                G�rer les partenariats
            </a>

            <a href="{{ route('admin.settings.institutions.edit', $institution) }}" class="inline-flex items-center px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition">
                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                </svg>
                Modifier
            </a>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <div class="lg:col-span-2 space-y-6">
            <div class="bg-white rounded-lg shadow p-6">
                <div class="flex items-start space-x-4">
                    @if($institution->logo_url)
                        <img src="{{ $institution->logo_url }}" alt="{{ $institution->name }}" class="h-16 w-16 object-contain">
                    @else
                        <div class="h-16 w-16 rounded bg-gray-200 flex items-center justify-center">
                            <span class="text-gray-500 text-xl font-bold">{{ strtoupper(substr($institution->short_name ?? $institution->name, 0, 2)) }}</span>
                        </div>
                    @endif
                    <div class="flex-1">
                        <h2 class="text-xl font-semibold text-gray-900">{{ $institution->name }}</h2>
                        <p class="text-gray-500">{{ $institution->code }}</p>
                        <div class="mt-2 flex items-center space-x-2">
                            <span class="px-2 py-1 text-xs rounded-full bg-{{ $institution->type->color() }}-100 text-{{ $institution->type->color() }}-800">
                                {{ $institution->type->label() }}
                            </span>
                            @if($institution->is_active)
                                <span class="px-2 py-1 text-xs rounded-full bg-green-100 text-green-800">Actif</span>
                            @else
                                <span class="px-2 py-1 text-xs rounded-full bg-red-100 text-red-800">Inactif</span>
                            @endif
                        </div>
                    </div>
                </div>

                @if($institution->description)
                    <div class="mt-4 pt-4 border-t">
                        <p class="text-sm text-gray-600">{{ $institution->description }}</p>
                    </div>
                @endif
            </div>

            <div class="bg-white rounded-lg shadow p-6">
                <h3 class="text-lg font-medium text-gray-900 border-b pb-3 mb-4">Coordonnées</h3>

                <dl class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <dt class="text-sm font-medium text-gray-500">Pays</dt>
                        <dd class="mt-1 text-sm text-gray-900">{{ $institution->country?->name ?? '-' }}</dd>
                    </div>
                    <div>
                        <dt class="text-sm font-medium text-gray-500">Téléphone</dt>
                        <dd class="mt-1 text-sm text-gray-900">{{ $institution->phone ?? '-' }}</dd>
                    </div>
                    <div>
                        <dt class="text-sm font-medium text-gray-500">Email</dt>
                        <dd class="mt-1 text-sm text-gray-900">
                            @if($institution->email)
                                <a href="mailto:{{ $institution->email }}" class="text-blue-600 hover:text-blue-800">{{ $institution->email }}</a>
                            @else
                                -
                            @endif
                        </dd>
                    </div>
                    <div>
                        <dt class="text-sm font-medium text-gray-500">Site web</dt>
                        <dd class="mt-1 text-sm text-gray-900">
                            @if($institution->website)
                                <a href="{{ $institution->website }}" target="_blank" class="text-blue-600 hover:text-blue-800">{{ $institution->website }}</a>
                            @else
                                -
                            @endif
                        </dd>
                    </div>
                    <div class="md:col-span-2">
                        <dt class="text-sm font-medium text-gray-500">Adresse</dt>
                        <dd class="mt-1 text-sm text-gray-900">{{ $institution->address ?? '-' }}</dd>
                    </div>
                </dl>
            </div>
        </div>

        <div class="space-y-6">
            <div class="bg-white rounded-lg shadow p-6">
                <h3 class="text-lg font-medium text-gray-900 border-b pb-3 mb-4">Statistiques</h3>

                <div class="space-y-4">
                    <div class="flex justify-between items-center">
                        <span class="text-sm text-gray-500">Utilisateurs</span>
                        <span class="text-lg font-semibold text-gray-900">{{ $institution->users_count }}</span>
                    </div>
                    <div class="flex justify-between items-center">
                        <span class="text-sm text-gray-500">Datasets</span>
                        <span class="text-lg font-semibold text-gray-900">{{ $institution->datasets_count }}</span>
                    </div>
                    <div class="flex justify-between items-center">
                        <span class="text-sm text-gray-500">Stations</span>
                        <span class="text-lg font-semibold text-gray-900">{{ $institution->stations_count }}</span>
                    </div>
                </div>
            </div>

            <div class="bg-white rounded-lg shadow p-6">
                <h3 class="text-lg font-medium text-gray-900 border-b pb-3 mb-4">Métadonnées</h3>

                <div class="space-y-3 text-sm">
                    <div class="flex justify-between">
                        <span class="text-gray-500">Créé le</span>
                        <span class="text-gray-900">{{ $institution->created_at->format('d/m/Y') }}</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-gray-500">Modifié le</span>
                        <span class="text-gray-900">{{ $institution->updated_at->format('d/m/Y') }}</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

