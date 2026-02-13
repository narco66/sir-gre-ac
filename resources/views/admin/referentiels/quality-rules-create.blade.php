@extends('layouts.admin')

@section('title', 'Nouvelle règle qualité')
@section('header', 'Ajouter une règle qualité')

@section('content')
<div class="max-w-4xl space-y-6">
    <form method="POST" action="{{ route('admin.referentiels.quality-rules.store') }}" class="bg-white rounded-lg shadow p-6 space-y-4">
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
                <label class="block text-sm font-medium text-gray-700 mb-1">Catégorie</label>
                <input name="category" value="{{ old('category') }}" class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Sévérité *</label>
                <select name="severity" class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500" required>
                    @foreach($severities as $severity)
                        <option value="{{ $severity->value }}" {{ old('severity') === $severity->value ? 'selected' : '' }}>
                            {{ $severity->label() ?? ucfirst($severity->value) }}
                        </option>
                    @endforeach
                </select>
                @error('severity')<p class="text-sm text-red-600">{{ $message }}</p>@enderror
            </div>
        </div>
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Description</label>
            <textarea name="description" rows="3" class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">{{ old('description') }}</textarea>
        </div>
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Message</label>
            <input name="message" value="{{ old('message') }}" class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
        </div>
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Configuration JSON</label>
            <textarea name="rule_config" rows="4" class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500" placeholder='{"min": 0, "max": 100}'>{{ old('rule_config') }}</textarea>
            @error('rule_config')<p class="text-sm text-red-600">{{ $message }}</p>@enderror
        </div>
        <label class="inline-flex items-center gap-2">
            <input type="checkbox" name="is_active" value="1" {{ old('is_active', true) ? 'checked' : '' }}>
            <span class="text-sm text-gray-700">Active</span>
        </label>
        <div class="flex items-center gap-2">
            <a href="{{ route('admin.referentiels.quality-rules') }}" class="px-4 py-2 bg-gray-100 text-gray-700 rounded-md hover:bg-gray-200">Annuler</a>
            <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700">Créer</button>
        </div>
    </form>
</div>
@endsection
