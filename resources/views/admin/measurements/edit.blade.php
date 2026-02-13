@extends('layouts.admin')

@section('title', 'Modifier Mesure')
@section('header', 'Modifier Mesure')

@section('content')
<div class="max-w-4xl">
    <form method="POST" action="{{ route('admin.measurements.update', $measurement) }}" class="space-y-6">
        @csrf
        @method('PUT')

        <div class="bg-white rounded-lg shadow p-6 space-y-6">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label class="block text-sm font-medium text-gray-700">Station *</label>
                    <select name="station_id" required
                        class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 @error('station_id') border-red-300 @enderror">
                        @foreach($stations as $station)
                            <option value="{{ $station->id }}" {{ old('station_id', $measurement->station_id) == $station->id ? 'selected' : '' }}>
                                {{ $station->name }}
                            </option>
                        @endforeach
                    </select>
                    @error('station_id')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700">Dataset *</label>
                    <select name="dataset_id" required
                        class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 @error('dataset_id') border-red-300 @enderror">
                        @foreach($datasets as $dataset)
                            <option value="{{ $dataset->id }}" {{ old('dataset_id', $measurement->dataset_id) == $dataset->id ? 'selected' : '' }}>
                                {{ $dataset->title }}
                            </option>
                        @endforeach
                    </select>
                    @error('dataset_id')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700">Parametre *</label>
                    <select name="parameter_id" required
                        class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 @error('parameter_id') border-red-300 @enderror">
                        @foreach($parameters as $parameter)
                            <option value="{{ $parameter->id }}" {{ old('parameter_id', $measurement->parameter_id) == $parameter->id ? 'selected' : '' }}>
                                {{ $parameter->name }}
                            </option>
                        @endforeach
                    </select>
                    @error('parameter_id')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700">Unite *</label>
                    <select name="unit_id" required
                        class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 @error('unit_id') border-red-300 @enderror">
                        @foreach($units as $unit)
                            <option value="{{ $unit->id }}" {{ old('unit_id', $measurement->unit_id) == $unit->id ? 'selected' : '' }}>
                                {{ $unit->name }}
                            </option>
                        @endforeach
                    </select>
                    @error('unit_id')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700">Date *</label>
                    <input type="datetime-local" name="measured_at" value="{{ old('measured_at', $measurement->measured_at?->format('Y-m-d\\TH:i')) }}" required
                        class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 @error('measured_at') border-red-300 @enderror">
                    @error('measured_at')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700">Valeur *</label>
                    <input type="number" name="value" step="0.000001" value="{{ old('value', $measurement->value) }}" required
                        class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 @error('value') border-red-300 @enderror">
                    @error('value')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700">Quality flag</label>
                    <input type="text" name="quality_flag" value="{{ old('quality_flag', $measurement->quality_flag) }}"
                        class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 @error('quality_flag') border-red-300 @enderror">
                    @error('quality_flag')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
                </div>
            </div>
        </div>

        <div class="flex items-center justify-between">
            <a href="{{ route('admin.measurements.show', $measurement) }}" class="px-4 py-2 text-gray-700 bg-gray-200 rounded-lg hover:bg-gray-300 transition">
                Annuler
            </a>
            <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition">
                Enregistrer
            </button>
        </div>
    </form>
</div>
@endsection
