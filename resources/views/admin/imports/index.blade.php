@extends('layouts.admin')

@section('title', 'Imports')
@section('header', 'Imports')

@section('content')
<div class="space-y-6">
    <div class="flex items-center justify-between">
        <div>
            <p class="text-gray-600">Gérez les imports de données et leurs statuts.</p>
        </div>
        @can('create', \App\Models\ImportBatch::class)
        <a href="{{ route('admin.imports.create') }}" class="inline-flex items-center px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition">
            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
            </svg>
            Nouvel Import
        </a>
        @endcan
    </div>

    <div class="bg-white rounded-lg shadow p-4">
        <form method="GET" class="grid grid-cols-1 md:grid-cols-4 gap-4">
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Dataset</label>
                <select name="dataset_id" class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                    <option value="">Tous</option>
                    @foreach($datasets as $dataset)
                        <option value="{{ $dataset->id }}" {{ request('dataset_id') == $dataset->id ? 'selected' : '' }}>
                            {{ $dataset->title }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Statut</label>
                <select name="status" class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                    <option value="">Tous</option>
                    @foreach($statuses as $status)
                        <option value="{{ $status->value }}" {{ request('status') === $status->value ? 'selected' : '' }}>
                            {{ $status->label() }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="flex items-end">
                <button type="submit" class="w-full px-4 py-2 bg-gray-800 text-white rounded-md hover:bg-gray-700 transition">
                    Filtrer
                </button>
            </div>
        </form>
    </div>

    <div class="bg-white rounded-lg shadow overflow-hidden">
        <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Dataset</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Lancement</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Statut</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Lignes</th>
                    <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-200">
                @forelse($imports as $import)
                    <tr>
                        <td class="px-6 py-4">
                            <p class="text-sm font-medium text-gray-900">{{ $import->dataset?->title ?? '-' }}</p>
                            <p class="text-xs text-gray-500">{{ $import->original_filename ?? $import->file_path ?? '-' }}</p>
                        </td>
                        <td class="px-6 py-4 text-sm text-gray-500">{{ $import->created_at?->format('d/m/Y H:i') }}</td>
                        <td class="px-6 py-4">
                            <span class="px-2 py-1 text-xs rounded-full bg-{{ $import->status->color() }}-100 text-{{ $import->status->color() }}-800">
                                {{ $import->status->label() }}
                            </span>
                        </td>
                        <td class="px-6 py-4 text-sm text-gray-500">
                            {{ number_format($import->rows_processed) }} / {{ number_format($import->rows_total) }}
                        </td>
                        <td class="px-6 py-4 text-right text-sm">
                            <a href="{{ route('admin.imports.show', $import) }}" class="text-blue-600 hover:text-blue-800">
                                Voir
                            </a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="px-6 py-8 text-center text-gray-500">
                            Aucun import trouve
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>

        @if($imports->hasPages())
            <div class="px-6 py-4 border-t">
                {{ $imports->links() }}
            </div>
        @endif
    </div>
</div>
@endsection
