@extends('layouts.admin')

@section('title', 'Modifier Dataset')
@section('header', 'Modifier le Dataset')

@section('content')
<div class="max-w-4xl">
    <form method="POST" action="{{ route('admin.datasets.update', $dataset) }}" class="space-y-6">
        @csrf
        @method('PUT')

        <div class="bg-white rounded-lg shadow p-6 space-y-6">
            <div class="flex items-center justify-between border-b pb-3">
                <h3 class="text-lg font-medium text-gray-900">Informations générales</h3>
                <span class="px-3 py-1 text-sm rounded-full bg-{{ $dataset->status->color() }}-100 text-{{ $dataset->status->color() }}-800">
                    {{ $dataset->status->label() }}
                </span>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div class="md:col-span-2">
                    <label for="title" class="block text-sm font-medium text-gray-700">Titre *</label>
                    <input type="text" name="title" id="title" value="{{ old('title', $dataset->title) }}" required
                        class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 @error('title') border-red-300 @enderror">
                    @error('title')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="code" class="block text-sm font-medium text-gray-700">Code *</label>
                    <input type="text" name="code" id="code" value="{{ old('code', $dataset->code) }}" required
                        class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 @error('code') border-red-300 @enderror">
                    @error('code')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="institution_id" class="block text-sm font-medium text-gray-700">Institution *</label>
                    <select name="institution_id" id="institution_id" required
                        class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 @error('institution_id') border-red-300 @enderror">
                        @foreach($institutions as $institution)
                            <option value="{{ $institution->id }}" {{ old('institution_id', $dataset->institution_id) == $institution->id ? 'selected' : '' }}>
                                {{ $institution->name }}
                            </option>
                        @endforeach
                    </select>
                    @error('institution_id')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div class="md:col-span-2">
                    <label for="description" class="block text-sm font-medium text-gray-700">Description</label>
                    <textarea name="description" id="description" rows="3"
                        class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 @error('description') border-red-300 @enderror">{{ old('description', $dataset->description) }}</textarea>
                    @error('description')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>
            </div>
        </div>

        <div class="bg-white rounded-lg shadow p-6 space-y-6">
            <h3 class="text-lg font-medium text-gray-900 border-b pb-3">Classification et accès</h3>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label for="classification" class="block text-sm font-medium text-gray-700">Classification *</label>
                    <select name="classification" id="classification" required
                        class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 @error('classification') border-red-300 @enderror">
                        @foreach($classifications as $classification)
                            <option value="{{ $classification->value }}" {{ old('classification', $dataset->classification->value) === $classification->value ? 'selected' : '' }}>
                                {{ $classification->label() }}
                            </option>
                        @endforeach
                    </select>
                    @error('classification')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="license" class="block text-sm font-medium text-gray-700">Licence</label>
                    <select name="license" id="license"
                        class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 @error('license') border-red-300 @enderror">
                        <option value="">Non spécifiée</option>
                        <option value="CC-BY-4.0" {{ old('license', $dataset->license) === 'CC-BY-4.0' ? 'selected' : '' }}>CC BY 4.0</option>
                        <option value="CC-BY-SA-4.0" {{ old('license', $dataset->license) === 'CC-BY-SA-4.0' ? 'selected' : '' }}>CC BY-SA 4.0</option>
                        <option value="CC-BY-NC-4.0" {{ old('license', $dataset->license) === 'CC-BY-NC-4.0' ? 'selected' : '' }}>CC BY-NC 4.0</option>
                        <option value="ODbL-1.0" {{ old('license', $dataset->license) === 'ODbL-1.0' ? 'selected' : '' }}>ODbL 1.0</option>
                        <option value="proprietary" {{ old('license', $dataset->license) === 'proprietary' ? 'selected' : '' }}>Propriétaire</option>
                    </select>
                    @error('license')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>
            </div>
        </div>

        <div class="bg-white rounded-lg shadow p-6 space-y-6">
            <h3 class="text-lg font-medium text-gray-900 border-b pb-3">Couverture temporelle</h3>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label for="temporal_start" class="block text-sm font-medium text-gray-700">Date de début</label>
                    <input type="date" name="temporal_start" id="temporal_start"
                        value="{{ old('temporal_start', $dataset->temporal_start?->format('Y-m-d')) }}"
                        class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 @error('temporal_start') border-red-300 @enderror">
                    @error('temporal_start')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="temporal_end" class="block text-sm font-medium text-gray-700">Date de fin</label>
                    <input type="date" name="temporal_end" id="temporal_end"
                        value="{{ old('temporal_end', $dataset->temporal_end?->format('Y-m-d')) }}"
                        class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 @error('temporal_end') border-red-300 @enderror">
                    @error('temporal_end')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>
            </div>
        </div>

        <div class="bg-white rounded-lg shadow p-6 space-y-6">
            <h3 class="text-lg font-medium text-gray-900 border-b pb-3">Métadonnées</h3>

            <div class="grid grid-cols-1 gap-6">
                <div>
                    <label for="source" class="block text-sm font-medium text-gray-700">Source des données</label>
                    <input type="text" name="source" id="source" value="{{ old('source', $dataset->source) }}"
                        class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 @error('source') border-red-300 @enderror">
                    @error('source')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="keywords" class="block text-sm font-medium text-gray-700">Mots-clés</label>
                    <input type="text" name="keywords" id="keywords"
                        value="{{ old('keywords', is_array($dataset->keywords) ? implode(', ', $dataset->keywords) : $dataset->keywords) }}"
                        class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 @error('keywords') border-red-300 @enderror">
                    @error('keywords')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                    <p class="mt-1 text-xs text-gray-500">Séparez les mots-clés par des virgules</p>
                </div>
            </div>
        </div>

        <div class="flex items-center justify-between">
            <div>
                @can('delete', $dataset)
                    <button type="button" onclick="confirmDelete()" class="px-4 py-2 text-red-600 hover:text-red-800 transition">
                        Supprimer ce dataset
                    </button>
                @endcan
            </div>
            <div class="flex items-center space-x-4">
                <a href="{{ route('admin.datasets.show', $dataset) }}" class="px-4 py-2 text-gray-700 bg-gray-200 rounded-lg hover:bg-gray-300 transition">
                    Annuler
                </a>
                <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition">
                    Enregistrer les modifications
                </button>
            </div>
        </div>
    </form>

    @can('delete', $dataset)
    <form id="delete-form" method="POST" action="{{ route('admin.datasets.destroy', $dataset) }}" class="hidden">
        @csrf
        @method('DELETE')
    </form>
    @endcan
</div>

@push('scripts')
<script>
function confirmDelete() {
    if (confirm('Êtes-vous sûr de vouloir supprimer ce dataset ? Cette action est irréversible.')) {
        document.getElementById('delete-form').submit();
    }
}
</script>
@endpush
@endsection
