@extends('layouts.admin')

@section('title', 'Détail audit')
@section('header', 'Détail audit')

@section('content')
<div class="space-y-6">
    <div class="bg-white rounded-lg shadow p-6">
        <div class="flex items-start justify-between">
            <div>
                <h2 class="text-2xl font-bold text-gray-900">{{ ucfirst($log->event) }}</h2>
                <p class="text-sm text-gray-500 mt-1">{{ $log->created_at->format('d/m/Y H:i') }}</p>
            </div>
            <a href="{{ route('admin.audit.index') }}" class="text-sm text-blue-600 hover:text-blue-800">Retour</a>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <div class="lg:col-span-2 space-y-6">
            <div class="bg-white rounded-lg shadow p-6">
                <h3 class="text-lg font-medium text-gray-900 mb-4">Détails</h3>
                <dl class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <dt class="text-sm text-gray-500">Utilisateur</dt>
                        <dd class="text-sm font-medium text-gray-900">{{ $log->user?->name ?? 'Système' }}</dd>
                    </div>
                    <div>
                        <dt class="text-sm text-gray-500">Événement</dt>
                        <dd class="text-sm font-medium text-gray-900">{{ ucfirst($log->event) }}</dd>
                    </div>
                    <div>
                        <dt class="text-sm text-gray-500">Type</dt>
                        <dd class="text-sm font-medium text-gray-900">{{ class_basename($log->auditable_type) }}</dd>
                    </div>
                    <div>
                        <dt class="text-sm text-gray-500">ID</dt>
                        <dd class="text-sm font-medium text-gray-900">{{ $log->auditable_id }}</dd>
                    </div>
                    <div>
                        <dt class="text-sm text-gray-500">IP</dt>
                        <dd class="text-sm font-medium text-gray-900">{{ $log->ip_address ?? '-' }}</dd>
                    </div>
                    <div>
                        <dt class="text-sm text-gray-500">User Agent</dt>
                        <dd class="text-sm font-medium text-gray-900 break-all">{{ $log->user_agent ?? '-' }}</dd>
                    </div>
                </dl>
            </div>
        </div>
        <div class="space-y-6">
            <div class="bg-white rounded-lg shadow p-6">
                <h3 class="text-lg font-medium text-gray-900 mb-4">Données</h3>
                <div class="space-y-4">
                    <div>
                        <p class="text-sm text-gray-500">Avant</p>
                        <pre class="mt-2 text-xs bg-gray-50 p-3 rounded border border-gray-200 overflow-auto">{{ json_encode($log->before, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE) }}</pre>
                    </div>
                    <div>
                        <p class="text-sm text-gray-500">Apres</p>
                        <pre class="mt-2 text-xs bg-gray-50 p-3 rounded border border-gray-200 overflow-auto">{{ json_encode($log->after, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE) }}</pre>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
