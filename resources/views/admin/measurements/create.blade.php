@extends('layouts.admin')

@section('title', 'Nouvelle mesure')
@section('header', 'Créer une mesure')

@section('content')
<div class="max-w-5xl space-y-6">
    <form method="POST" action="{{ route('admin.measurements.store') }}" class="bg-white rounded-lg shadow p-6 space-y-4">
        @csrf
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Station *</label>
                <select name="station_id" class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500" required>
                    <option value="">Sélectionner</option>
                    @foreach($stations as $station)
                        <option value="{{ $station->id }}" {{ old('station_id', $selectedStation?->id) == $station->id ? 'selected' : '' }}>
                            {{ $station->name }} ({{ $station->code }})
                        </option>
                    @endforeach
                </select>
                @error('station_id')<p class="text-sm text-red-600">{{ $message }}</p>@enderror
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Dataset *</label>
                <select name="dataset_id" class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500" required>
                    <option value="">Sélectionner</option>
                    @foreach($datasets as $dataset)
                        <option value="{{ $dataset->id }}" {{ old('dataset_id', $selectedDataset?->id) == $dataset->id ? 'selected' : '' }}>
                            {{ $dataset->title }}
                        </option>
                    @endforeach
                </select>
                @error('dataset_id')<p class="text-sm text-red-600">{{ $message }}</p>@enderror
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Paramètre *</label>
                <select name="parameter_id" class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500" required>
                    <option value="">Sélectionner</option>
                    @foreach($parameters as $parameter)
                        <option value="{{ $parameter->id }}" {{ old('parameter_id') == $parameter->id ? 'selected' : '' }}>
                            {{ $parameter->name }} ({{ $parameter->code }})
                        </option>
                    @endforeach
                </select>
                @error('parameter_id')<p class="text-sm text-red-600">{{ $message }}</p>@enderror
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Unité *</label>
                <select name="unit_id" class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500" required>
                    <option value="">Sélectionner</option>
                    @foreach($units as $unit)
                        <option value="{{ $unit->id }}" {{ old('unit_id') == $unit->id ? 'selected' : '' }}>
                            {{ $unit->name }} ({{ $unit->symbol }})
                        </option>
                    @endforeach
                </select>
                @error('unit_id')<p class="text-sm text-red-600">{{ $message }}</p>@enderror
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Valeur *</label>
                <input type="number" step="0.0001" name="value" value="{{ old('value') }}" class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500" required>
                @error('value')<p class="text-sm text-red-600">{{ $message }}</p>@enderror
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Date/heure *</label>
                <input type="datetime-local" name="measured_at" value="{{ old('measured_at') }}" class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500" required>
                @error('measured_at')<p class="text-sm text-red-600">{{ $message }}</p>@enderror
            </div>
        </div>

        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Qualité</label>
            <input type="text" name="quality_flag" value="{{ old('quality_flag') }}" class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500" placeholder="ex: ok / suspect">
        </div>

        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Remarques</label>
            <textarea name="remarks" rows="3" class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">{{ old('remarks') }}</textarea>
        </div>

        <div class="flex items-center gap-2">
            <a href="{{ route('admin.measurements.index') }}" class="px-4 py-2 bg-gray-100 text-gray-700 rounded-md hover:bg-gray-200">Annuler</a>
            <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700">Créer</button>
        </div>
    </form>
</div>
@endsection
