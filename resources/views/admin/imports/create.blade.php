@extends('layouts.admin')

@section('title', 'Nouvel Import')
@section('header', 'Importer des données')

@section('content')
<div class="max-w-3xl">
    <form method="POST" action="{{ route('admin.imports.store') }}" enctype="multipart/form-data" class="space-y-6">
        @csrf

        <div class="bg-white rounded-lg shadow p-6 space-y-6">
            <h3 class="text-lg font-medium text-gray-900 border-b pb-3">Source des données</h3>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Dataset cible *</label>
                <select name="dataset_id" required
                    class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 @error('dataset_id') border-red-300 @enderror">
                    <option value="">Sélectionner un dataset...</option>
                    @foreach($datasets as $dataset)
                        <option value="{{ $dataset->id }}" {{ old('dataset_id', $selectedDataset?->id) == $dataset->id ? 'selected' : '' }}>
                            {{ $dataset->title }} ({{ $dataset->code }})
                        </option>
                    @endforeach
                </select>
                @error('dataset_id')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Fichier à importer *</label>
                <div class="mt-1 flex justify-center px-6 pt-5 pb-6 border-2 border-gray-300 border-dashed rounded-md hover:border-blue-400 transition"
                    x-data="{ dragover: false }"
                    x-on:dragover.prevent="dragover = true"
                    x-on:dragleave="dragover = false"
                    x-on:drop.prevent="dragover = false; $refs.fileInput.files = $event.dataTransfer.files"
                    :class="{ 'border-blue-400 bg-blue-50': dragover }">
                    <div class="space-y-1 text-center">
                        <svg class="mx-auto h-12 w-12 text-gray-400" stroke="currentColor" fill="none" viewBox="0 0 48 48">
                            <path d="M28 8H12a4 4 0 00-4 4v20m32-12v8m0 0v8a4 4 0 01-4 4H12a4 4 0 01-4-4v-4m32-4l-3.172-3.172a4 4 0 00-5.656 0L28 28M8 32l9.172-9.172a4 4 0 015.656 0L28 28m0 0l4 4m4-24h8m-4-4v8m-12 4h.02" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                        </svg>
                        <div class="flex text-sm text-gray-600">
                            <label for="file" class="relative cursor-pointer bg-white rounded-md font-medium text-blue-600 hover:text-blue-500 focus-within:outline-none">
                                <span>Sélectionner un fichier</span>
                                <input id="file" name="file" type="file" accept=".csv,.xlsx,.xls" required x-ref="fileInput"
                                    class="sr-only">
                            </label>
                            <p class="pl-1">ou glisser-déposer</p>
                        </div>
                        <p class="text-xs text-gray-500">CSV, Excel jusqu'à 50MB</p>
                    </div>
                </div>
                @error('file')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Format du fichier *</label>
                <div class="flex space-x-4">
                    <label class="flex items-center">
                        <input type="radio" name="file_format" value="csv" {{ old('file_format', 'csv') === 'csv' ? 'checked' : '' }}
                            class="rounded-full border-gray-300 text-blue-600 focus:ring-blue-500">
                        <span class="ml-2 text-sm text-gray-700">CSV</span>
                    </label>
                    <label class="flex items-center">
                        <input type="radio" name="file_format" value="excel" {{ old('file_format') === 'excel' ? 'checked' : '' }}
                            class="rounded-full border-gray-300 text-blue-600 focus:ring-blue-500">
                        <span class="ml-2 text-sm text-gray-700">Excel (XLSX/XLS)</span>
                    </label>
                </div>
                @error('file_format')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
            </div>
        </div>

        <div class="bg-white rounded-lg shadow p-6 space-y-6">
            <h3 class="text-lg font-medium text-gray-900 border-b pb-3">Options d'import</h3>

            <div class="flex items-center">
                <input type="checkbox" name="skip_header" value="1" id="skip_header" {{ old('skip_header', true) ? 'checked' : '' }}
                    class="rounded border-gray-300 text-blue-600 focus:ring-blue-500">
                <label for="skip_header" class="ml-2 text-sm text-gray-700">Ignorer la première ligne (en-tête)</label>
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Format de date</label>
                <select name="date_format"
                    class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                    <option value="Y-m-d H:i:s" {{ old('date_format') === 'Y-m-d H:i:s' ? 'selected' : '' }}>AAAA-MM-JJ HH:MM:SS (2024-01-15 14:30:00)</option>
                    <option value="d/m/Y H:i:s" {{ old('date_format') === 'd/m/Y H:i:s' ? 'selected' : '' }}>JJ/MM/AAAA HH:MM:SS (15/01/2024 14:30:00)</option>
                    <option value="d/m/Y H:i" {{ old('date_format') === 'd/m/Y H:i' ? 'selected' : '' }}>JJ/MM/AAAA HH:MM (15/01/2024 14:30)</option>
                    <option value="Y-m-d" {{ old('date_format') === 'Y-m-d' ? 'selected' : '' }}>AAAA-MM-JJ (2024-01-15)</option>
                    <option value="d/m/Y" {{ old('date_format') === 'd/m/Y' ? 'selected' : '' }}>JJ/MM/AAAA (15/01/2024)</option>
                </select>
                @error('date_format')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
            </div>
        </div>

        <div class="bg-blue-50 rounded-lg p-4">
            <div class="flex">
                <svg class="h-5 w-5 text-blue-400" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd" />
                </svg>
                <div class="ml-3 text-sm text-blue-700">
                    <p class="font-medium">Structure attendue du fichier</p>
                    <ul class="mt-2 list-disc list-inside space-y-1">
                        <li>Colonne 1: Code station</li>
                        <li>Colonne 2: Date/heure de mesure</li>
                        <li>Colonne 3: Code paramètre</li>
                        <li>Colonne 4: Valeur mesurée</li>
                        <li>Colonne 5: Code unité (optionnel)</li>
                        <li>Colonne 6: Commentaire (optionnel)</li>
                    </ul>
                </div>
            </div>
        </div>

        <div class="flex items-center justify-end space-x-3">
            <a href="{{ route('admin.imports.index') }}" class="px-4 py-2 text-gray-700 bg-gray-200 rounded-lg hover:bg-gray-300 transition">
                Annuler
            </a>
            <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition">
                Démarrer l'import
            </button>
        </div>
    </form>
</div>
@endsection
