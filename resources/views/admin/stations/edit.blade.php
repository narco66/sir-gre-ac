@extends('layouts.admin')

@section('title', 'Modifier Station')
@section('header', 'Modifier la Station')

@section('content')
<div class="max-w-4xl">
    <form method="POST" action="{{ route('admin.stations.update', $station) }}" class="space-y-6">
        @csrf
        @method('PUT')

        <div class="bg-white rounded-lg shadow p-6 space-y-6">
            <div class="flex items-center justify-between border-b pb-3">
                <h3 class="text-lg font-medium text-gray-900">Identification</h3>
                @if($station->is_active)
                    <span class="inline-flex items-center px-2 py-1 text-xs rounded-full bg-green-100 text-green-800">
                        <span class="w-2 h-2 mr-1 bg-green-500 rounded-full"></span>
                        Active
                    </span>
                @else
                    <span class="inline-flex items-center px-2 py-1 text-xs rounded-full bg-gray-100 text-gray-800">
                        <span class="w-2 h-2 mr-1 bg-gray-400 rounded-full"></span>
                        Inactive
                    </span>
                @endif
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div class="md:col-span-2">
                    <label for="name" class="block text-sm font-medium text-gray-700">Nom de la station *</label>
                    <input type="text" name="name" id="name" value="{{ old('name', $station->name) }}" required
                        class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 @error('name') border-red-300 @enderror">
                    @error('name')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="code" class="block text-sm font-medium text-gray-700">Code *</label>
                    <input type="text" name="code" id="code" value="{{ old('code', $station->code) }}" required
                        class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 @error('code') border-red-300 @enderror">
                    @error('code')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="type" class="block text-sm font-medium text-gray-700">Type de station *</label>
                    <select name="type" id="type" required
                        class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 @error('type') border-red-300 @enderror">
                        @foreach($types as $type)
                            <option value="{{ $type->value }}" {{ old('type', $station->type->value) === $type->value ? 'selected' : '' }}>
                                {{ $type->label() }}
                            </option>
                        @endforeach
                    </select>
                    @error('type')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div class="md:col-span-2">
                    <label for="description" class="block text-sm font-medium text-gray-700">Description</label>
                    <textarea name="description" id="description" rows="2"
                        class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 @error('description') border-red-300 @enderror">{{ old('description', $station->description) }}</textarea>
                    @error('description')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>
            </div>
        </div>

        <div class="bg-white rounded-lg shadow p-6 space-y-6">
            <h3 class="text-lg font-medium text-gray-900 border-b pb-3">Localisation géographique</h3>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <div>
                    <label for="latitude" class="block text-sm font-medium text-gray-700">Latitude *</label>
                    <input type="number" name="latitude" id="latitude" value="{{ old('latitude', $station->latitude) }}" required
                        step="0.000001" min="-90" max="90"
                        class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 @error('latitude') border-red-300 @enderror">
                    @error('latitude')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="longitude" class="block text-sm font-medium text-gray-700">Longitude *</label>
                    <input type="number" name="longitude" id="longitude" value="{{ old('longitude', $station->longitude) }}" required
                        step="0.000001" min="-180" max="180"
                        class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 @error('longitude') border-red-300 @enderror">
                    @error('longitude')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="altitude" class="block text-sm font-medium text-gray-700">Altitude (m)</label>
                    <input type="number" name="altitude" id="altitude" value="{{ old('altitude', $station->altitude) }}"
                        step="0.1"
                        class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 @error('altitude') border-red-300 @enderror">
                    @error('altitude')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label for="country_id" class="block text-sm font-medium text-gray-700">Pays *</label>
                    <select name="country_id" id="country_id" required
                        class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 @error('country_id') border-red-300 @enderror">
                        @foreach($countries as $country)
                            <option value="{{ $country->id }}" {{ old('country_id', $station->country_id) == $country->id ? 'selected' : '' }}>
                                {{ $country->name }}
                            </option>
                        @endforeach
                    </select>
                    @error('country_id')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="basin_id" class="block text-sm font-medium text-gray-700">Bassin hydrographique</label>
                    <select name="basin_id" id="basin_id"
                        class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 @error('basin_id') border-red-300 @enderror">
                        <option value="">Aucun</option>
                        @foreach($basins as $basin)
                            <option value="{{ $basin->id }}" {{ old('basin_id', $station->basin_id) == $basin->id ? 'selected' : '' }}>
                                {{ $basin->name }}
                            </option>
                        @endforeach
                    </select>
                    @error('basin_id')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <div>
                <label for="waterbody" class="block text-sm font-medium text-gray-700">Cours d'eau / Plan d'eau</label>
                <input type="text" name="waterbody" id="waterbody" value="{{ old('waterbody', $station->waterbody) }}"
                    class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 @error('waterbody') border-red-300 @enderror">
                @error('waterbody')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>
        </div>

        <div class="bg-white rounded-lg shadow p-6 space-y-6">
            <h3 class="text-lg font-medium text-gray-900 border-b pb-3">Rattachement</h3>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label for="institution_id" class="block text-sm font-medium text-gray-700">Institution responsable</label>
                    <select name="institution_id" id="institution_id"
                        class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 @error('institution_id') border-red-300 @enderror">
                        <option value="">Aucune</option>
                        @foreach($institutions as $institution)
                            <option value="{{ $institution->id }}" {{ old('institution_id', $station->institution_id) == $institution->id ? 'selected' : '' }}>
                                {{ $institution->name }}
                            </option>
                        @endforeach
                    </select>
                    @error('institution_id')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="dataset_id" class="block text-sm font-medium text-gray-700">Dataset par défaut</label>
                    <select name="dataset_id" id="dataset_id"
                        class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 @error('dataset_id') border-red-300 @enderror">
                        <option value="">Aucun</option>
                        @foreach($datasets as $dataset)
                            <option value="{{ $dataset->id }}" {{ old('dataset_id', $station->dataset_id) == $dataset->id ? 'selected' : '' }}>
                                {{ $dataset->title }}
                            </option>
                        @endforeach
                    </select>
                    @error('dataset_id')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <div class="flex items-center">
                <input type="checkbox" name="is_active" id="is_active" value="1"
                    {{ old('is_active', $station->is_active) ? 'checked' : '' }}
                    class="rounded border-gray-300 text-blue-600 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                <label for="is_active" class="ml-2 text-sm text-gray-700">Station active</label>
            </div>
        </div>

        <div class="bg-white rounded-lg shadow p-6 space-y-6">
            <h3 class="text-lg font-medium text-gray-900 border-b pb-3">Informations complémentaires</h3>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label for="installation_date" class="block text-sm font-medium text-gray-700">Date d'installation</label>
                    <input type="date" name="installation_date" id="installation_date"
                        value="{{ old('installation_date', $station->installation_date?->format('Y-m-d')) }}"
                        class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 @error('installation_date') border-red-300 @enderror">
                    @error('installation_date')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="operator" class="block text-sm font-medium text-gray-700">Opérateur</label>
                    <input type="text" name="operator" id="operator" value="{{ old('operator', $station->operator) }}"
                        class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 @error('operator') border-red-300 @enderror">
                    @error('operator')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>
            </div>
        </div>

        <div class="flex items-center justify-between">
            <div>
                @can('delete', $station)
                    <button type="button" onclick="confirmDelete()" class="px-4 py-2 text-red-600 hover:text-red-800 transition">
                        Supprimer cette station
                    </button>
                @endcan
            </div>
            <div class="flex items-center space-x-4">
                <a href="{{ route('admin.stations.show', $station) }}" class="px-4 py-2 text-gray-700 bg-gray-200 rounded-lg hover:bg-gray-300 transition">
                    Annuler
                </a>
                <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition">
                    Enregistrer les modifications
                </button>
            </div>
        </div>
    </form>

    @can('delete', $station)
    <form id="delete-form" method="POST" action="{{ route('admin.stations.destroy', $station) }}" class="hidden">
        @csrf
        @method('DELETE')
    </form>
    @endcan
</div>

@push('scripts')
<script>
function confirmDelete() {
    if (confirm('Êtes-vous sûr de vouloir supprimer cette station ? Cette action est irréversible.')) {
        document.getElementById('delete-form').submit();
    }
}
</script>
@endpush
@endsection
