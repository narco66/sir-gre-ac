@extends('layouts.admin')

@section('title', 'Nouveau bassin')
@section('header', 'Ajouter un bassin')

@section('content')
<div class="max-w-4xl space-y-6">
    <form method="POST" action="{{ route('admin.referentiels.basins.store') }}" class="bg-white rounded-lg shadow p-6 space-y-4">
        @csrf
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Code *</label>
                <input name="code" value="{{ old('code') }}" class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500" required>
                @error('code')<p class="text-sm text-red-600">{{ $message }}</p>@enderror
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Nom *</label>
                <input name="name" value="{{ old('name') }}" class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500" required>
                @error('name')<p class="text-sm text-red-600">{{ $message }}</p>@enderror
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Nom (EN)</label>
                <input name="name_en" value="{{ old('name_en') }}" class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Surface (km²)</label>
                <input type="number" step="0.01" name="area_km2" value="{{ old('area_km2') }}" class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
            </div>
        </div>
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Description</label>
            <textarea name="description" rows="3" class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">{{ old('description') }}</textarea>
        </div>
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Pays concernés</label>
            <select name="countries[]" multiple class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                @foreach($countries as $country)
                    <option value="{{ $country->code_iso2 }}" {{ collect(old('countries', []))->contains($country->code_iso2) ? 'selected' : '' }}>
                        {{ $country->name }} ({{ $country->code_iso2 }})
                    </option>
                @endforeach
            </select>
        </div>
        <div class="flex items-center gap-4">
            <label class="inline-flex items-center gap-2">
                <input type="checkbox" name="is_transboundary" value="1" {{ old('is_transboundary') ? 'checked' : '' }}>
                <span class="text-sm text-gray-700">Transfrontalier</span>
            </label>
            <label class="inline-flex items-center gap-2">
                <input type="checkbox" name="is_active" value="1" {{ old('is_active', true) ? 'checked' : '' }}>
                <span class="text-sm text-gray-700">Actif</span>
            </label>
        </div>
        <div class="flex items-center gap-2">
            <a href="{{ route('admin.referentiels.basins') }}" class="px-4 py-2 bg-gray-100 text-gray-700 rounded-md hover:bg-gray-200">Annuler</a>
            <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700">Créer</button>
        </div>
    </form>
</div>
@endsection
