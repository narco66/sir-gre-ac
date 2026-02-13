@extends('layouts.admin')

@section('title', 'Nouveau Dataset')
@section('header', 'Créer un nouveau Dataset')

@section('content')
<div class="max-w-4xl">
    <form method="POST" action="{{ route('admin.datasets.store') }}" class="space-y-6">
        @csrf

        <div class="bg-white rounded-lg shadow p-6 space-y-6">
            <h3 class="text-lg font-medium text-gray-900 border-b pb-3">Informations générales</h3>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div class="md:col-span-2">
                    <label for="title" class="block text-sm font-medium text-gray-700">Titre *</label>
                    <input type="text" name="title" id="title" value="{{ old('title') }}" required
                        class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 @error('title') border-red-300 @enderror">
                    @error('title')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="code" class="block text-sm font-medium text-gray-700">Code *</label>
                    <input type="text" name="code" id="code" value="{{ old('code') }}" required
                        placeholder="DS-XXX-YYYY"
                        class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 @error('code') border-red-300 @enderror">
                    @error('code')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="institution_id" class="block text-sm font-medium text-gray-700">Institution *</label>
                    <select name="institution_id" id="institution_id" required
                        class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 @error('institution_id') border-red-300 @enderror">
                        <option value="">Sélectionner...</option>
                        @foreach($institutions as $institution)
                            <option value="{{ $institution->id }}" {{ old('institution_id', auth()->user()->institution_id) == $institution->id ? 'selected' : '' }}>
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
                        class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 @error('description') border-red-300 @enderror">{{ old('description') }}</textarea>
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
                            <option value="{{ $classification->value }}" {{ old('classification', 'shared') === $classification->value ? 'selected' : '' }}>
                                {{ $classification->label() }}
                            </option>
                        @endforeach
                    </select>
                    @error('classification')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                    <p class="mt-1 text-xs text-gray-500">Détermine qui peut accéder aux données</p>
                </div>

                <div>
                    <label for="license" class="block text-sm font-medium text-gray-700">Licence</label>
                    <select name="license" id="license"
                        class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 @error('license') border-red-300 @enderror">
                        <option value="">Non spécifiée</option>
                        <option value="CC-BY-4.0" {{ old('license') === 'CC-BY-4.0' ? 'selected' : '' }}>CC BY 4.0</option>
                        <option value="CC-BY-SA-4.0" {{ old('license') === 'CC-BY-SA-4.0' ? 'selected' : '' }}>CC BY-SA 4.0</option>
                        <option value="CC-BY-NC-4.0" {{ old('license') === 'CC-BY-NC-4.0' ? 'selected' : '' }}>CC BY-NC 4.0</option>
                        <option value="ODbL-1.0" {{ old('license') === 'ODbL-1.0' ? 'selected' : '' }}>ODbL 1.0</option>
                        <option value="proprietary" {{ old('license') === 'proprietary' ? 'selected' : '' }}>Propriétaire</option>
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
                    <input type="date" name="temporal_start" id="temporal_start" value="{{ old('temporal_start') }}"
                        class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 @error('temporal_start') border-red-300 @enderror">
                    @error('temporal_start')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="temporal_end" class="block text-sm font-medium text-gray-700">Date de fin</label>
                    <input type="date" name="temporal_end" id="temporal_end" value="{{ old('temporal_end') }}"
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
                    <input type="text" name="source" id="source" value="{{ old('source') }}"
                        placeholder="Ex: Relevés terrain, API externe, etc."
                        class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 @error('source') border-red-300 @enderror">
                    @error('source')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="keywords" class="block text-sm font-medium text-gray-700">Mots-clés</label>
                    <input type="text" name="keywords" id="keywords" value="{{ old('keywords') }}"
                        placeholder="hydrologie, débit, fleuve congo, ..."
                        class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 @error('keywords') border-red-300 @enderror">
                    @error('keywords')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                    <p class="mt-1 text-xs text-gray-500">Séparez les mots-clés par des virgules</p>
                </div>
            </div>
        </div>

        <div class="flex items-center justify-end space-x-4">
            <a href="{{ route('admin.datasets.index') }}" class="px-4 py-2 text-gray-700 bg-gray-200 rounded-lg hover:bg-gray-300 transition">
                Annuler
            </a>
            <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition">
                Créer le dataset
            </button>
        </div>
    </form>
</div>
@endsection
