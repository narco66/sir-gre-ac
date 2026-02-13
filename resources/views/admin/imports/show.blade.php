@extends('layouts.admin')

@section('title', 'Import')
@section('header', 'Detail import')

@section('content')
<div class="space-y-6">
    <div class="bg-white rounded-lg shadow p-6">
        <div class="flex items-start justify-between">
            <div>
                <h2 class="text-2xl font-bold text-gray-900">Import #{{ $import->id }}</h2>
                <p class="text-sm text-gray-500 mt-1">{{ $import->dataset?->title ?? '-' }}</p>
            </div>
            <div class="flex items-center gap-2">
                <span class="px-3 py-1 text-sm rounded-full bg-{{ $import->status->color() }}-100 text-{{ $import->status->color() }}-800">
                    {{ $import->status->label() }}
                </span>
            </div>
        </div>

        <div class="mt-6 grid grid-cols-1 md:grid-cols-3 gap-6 text-sm text-gray-600">
            <div>
                <p class="text-gray-500">Fichier</p>
                <p class="text-gray-900">{{ $import->original_filename ?? $import->file_path ?? '-' }}</p>
            </div>
            <div>
                <p class="text-gray-500">Lignes traitées</p>
                <p class="text-gray-900">{{ number_format($import->rows_processed) }} / {{ number_format($import->rows_total) }}</p>
            </div>
            <div>
                <p class="text-gray-500">Déclenché par</p>
                <p class="text-gray-900">{{ $import->triggeredBy?->name ?? 'Système' }}</p>
            </div>
        </div>

        <div class="mt-6 flex flex-wrap gap-3">
            @can('cancel', $import)
                @if(!$import->status->isTerminal())
                    <form method="POST" action="{{ route('admin.imports.cancel', $import) }}">
                        @csrf
                        <button type="submit" class="inline-flex items-center px-4 py-2 bg-yellow-600 text-white rounded-lg hover:bg-yellow-700 transition">
                            Annuler
                        </button>
                    </form>
                @endif
            @endcan

            @can('retry', $import)
                @if($import->status->isTerminal())
                    <form method="POST" action="{{ route('admin.imports.retry', $import) }}">
                        @csrf
                        <button type="submit" class="inline-flex items-center px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition">
                            Relancer
                        </button>
                    </form>
                @endif
            @endcan

            @if(!empty($import->errors))
                <a href="{{ route('admin.imports.download-errors', $import) }}" class="inline-flex items-center px-4 py-2 bg-gray-600 text-white rounded-lg hover:bg-gray-700 transition">
                    Telecharger erreurs
                </a>
            @endif
        </div>
    </div>
</div>
@endsection
