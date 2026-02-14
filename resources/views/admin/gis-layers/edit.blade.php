@extends('layouts.admin')

@section('title', 'Modifier ' . $layer->name)
@section('header', 'Modifier la Couche SIG')

@section('content')
<div class="max-w-3xl">
    <form action="{{ route('admin.gis-layers.update', $layer) }}" method="POST" class="space-y-6">
        @csrf
        @method('PUT')

        <div class="bg-white rounded-lg shadow p-6 space-y-6">
            <h3 class="text-lg font-medium text-gray-900 border-b pb-3">Informations générales</h3>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label for="name" class="block text-sm font-medium text-gray-700 mb-1">Nom *</label>
                    <input type="text" name="name" id="name" value="{{ old('name', $layer->name) }}" required
                        class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 @error('name') border-red-500 @enderror">
                    @error('name')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="layer_name" class="block text-sm font-medium text-gray-700 mb-1">Nom technique (layer_name) *</label>
                    <input type="text" name="layer_name" id="layer_name" value="{{ old('layer_name', $layer->layer_name) }}" required
                        class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 @error('layer_name') border-red-500 @enderror">
                    @error('layer_name')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <div>
                <label for="description" class="block text-sm font-medium text-gray-700 mb-1">Description</label>
                <textarea name="description" id="description" rows="3"
                    class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 @error('description') border-red-500 @enderror">{{ old('description', $layer->description) }}</textarea>
                @error('description')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label for="layer_type" class="block text-sm font-medium text-gray-700 mb-1">Type *</label>
                    <select name="layer_type" id="layer_type" required
                        class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 @error('layer_type') border-red-500 @enderror">
                        <option value="">Sélectionner...</option>
                        @foreach($layerTypes as $type)
                            <option value="{{ $type }}" {{ old('layer_type', $layer->layer_type) === $type ? 'selected' : '' }}>
                                {{ strtoupper($type) }}
                            </option>
                        @endforeach
                    </select>
                    @error('layer_type')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="classification" class="block text-sm font-medium text-gray-700 mb-1">Classification *</label>
                    <select name="classification" id="classification" required
                        class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 @error('classification') border-red-500 @enderror">
                        <option value="">Sélectionner...</option>
                        @foreach($classifications as $classification)
                            <option value="{{ $classification->value }}" {{ old('classification', $layer->classification->value) === $classification->value ? 'selected' : '' }}>
                                {{ $classification->label() }}
                            </option>
                        @endforeach
                    </select>
                    @error('classification')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <div>
                <label for="dataset_id" class="block text-sm font-medium text-gray-700 mb-1">Dataset associé</label>
                <select name="dataset_id" id="dataset_id"
                    class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 @error('dataset_id') border-red-500 @enderror">
                    <option value="">Aucun</option>
                    @foreach($datasets as $dataset)
                        <option value="{{ $dataset->id }}" {{ old('dataset_id', $layer->dataset_id) == $dataset->id ? 'selected' : '' }}>
                            {{ $dataset->title }}
                        </option>
                    @endforeach
                </select>
                @error('dataset_id')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>
        </div>

        <div class="bg-white rounded-lg shadow p-6 space-y-6">
            <h3 class="text-lg font-medium text-gray-900 border-b pb-3">Configuration technique</h3>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label for="geometry_type" class="block text-sm font-medium text-gray-700 mb-1">Type de géométrie</label>
                    <input type="text" name="geometry_type" id="geometry_type" value="{{ old('geometry_type', $layer->geometry_type) }}"
                        placeholder="Point, LineString, Polygon..."
                        class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 @error('geometry_type') border-red-500 @enderror">
                    @error('geometry_type')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="srid" class="block text-sm font-medium text-gray-700 mb-1">SRID</label>
                    <input type="number" name="srid" id="srid" value="{{ old('srid', $layer->srid) }}"
                        class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 @error('srid') border-red-500 @enderror">
                    @error('srid')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <div>
                    <label for="style_name" class="block text-sm font-medium text-gray-700 mb-1">Style GeoServer</label>
                    <input type="text" name="style_name" id="style_name" value="{{ old('style_name', $layer->style_name) }}"
                        class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 @error('style_name') border-red-500 @enderror">
                    @error('style_name')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="style_id" class="block text-sm font-medium text-gray-700 mb-1">Style catalogue</label>
                    <select name="style_id" id="style_id"
                        class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 @error('style_id') border-red-500 @enderror">
                        <option value="">Aucun</option>
                        @foreach($styles as $style)
                            <option value="{{ $style->id }}" {{ (string) old('style_id', optional($layer->defaultStyle())->id) === (string) $style->id ? 'selected' : '' }}>
                                {{ $style->code }} - {{ $style->name }}
                            </option>
                        @endforeach
                    </select>
                    @error('style_id')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                    <a href="{{ route('admin.styles-wizard.index', ['layer_id' => $layer->id]) }}" class="mt-1 inline-block text-xs text-blue-600 hover:text-blue-800">
                        Ouvrir le wizard de liaison style/couche
                    </a>
                </div>

                <div>
                    <label for="min_zoom" class="block text-sm font-medium text-gray-700 mb-1">Zoom min</label>
                    <input type="number" name="min_zoom" id="min_zoom" value="{{ old('min_zoom', $layer->min_zoom) }}" min="0" max="22"
                        class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 @error('min_zoom') border-red-500 @enderror">
                    @error('min_zoom')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="max_zoom" class="block text-sm font-medium text-gray-700 mb-1">Zoom max</label>
                    <input type="number" name="max_zoom" id="max_zoom" value="{{ old('max_zoom', $layer->max_zoom) }}" min="0" max="22"
                        class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 @error('max_zoom') border-red-500 @enderror">
                    @error('max_zoom')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <div class="flex space-x-6">
                <label class="flex items-center">
                    <input type="hidden" name="is_active" value="0">
                    <input type="checkbox" name="is_active" value="1" {{ old('is_active', $layer->is_active) ? 'checked' : '' }}
                        class="rounded border-gray-300 text-blue-600 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                    <span class="ml-2 text-sm text-gray-700">Couche active</span>
                </label>

                <label class="flex items-center">
                    <input type="hidden" name="is_queryable" value="0">
                    <input type="checkbox" name="is_queryable" value="1" {{ old('is_queryable', $layer->is_queryable) ? 'checked' : '' }}
                        class="rounded border-gray-300 text-blue-600 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                    <span class="ml-2 text-sm text-gray-700">Interrogeable (GetFeatureInfo)</span>
                </label>
            </div>
        </div>

        <div class="flex items-center justify-between">
            <div>
                @can('delete', $layer)
                <form action="{{ route('admin.gis-layers.destroy', $layer) }}" method="POST" class="inline"
                    onsubmit="return confirm('Êtes-vous sûr de vouloir supprimer cette couche ?')">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="px-4 py-2 text-red-600 hover:text-red-800 transition">
                        Supprimer la couche
                    </button>
                </form>
                @endcan
            </div>

            <div class="flex items-center space-x-3">
                <a href="{{ route('admin.gis-layers.show', $layer) }}" class="px-4 py-2 text-gray-700 bg-gray-200 rounded-lg hover:bg-gray-300 transition">
                    Annuler
                </a>
                <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition">
                    Enregistrer
                </button>
            </div>
        </div>
    </form>
</div>
@endsection
