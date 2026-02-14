@php
    $isEdit = isset($style);
@endphp

<div class="grid grid-cols-1 md:grid-cols-2 gap-4">
    <div>
        <label class="block text-sm font-medium text-gray-700 mb-1" for="code">Code</label>
        <input id="code" name="code" type="text" value="{{ old('code', $style->code ?? '') }}"
               class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 @error('code') border-red-500 @enderror">
        @error('code')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
    </div>
    <div>
        <label class="block text-sm font-medium text-gray-700 mb-1" for="name">Nom</label>
        <input id="name" name="name" type="text" value="{{ old('name', $style->name ?? '') }}"
               class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 @error('name') border-red-500 @enderror">
        @error('name')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
    </div>
</div>

<div class="mt-4">
    <label class="block text-sm font-medium text-gray-700 mb-1" for="geometry_type">Type de geometrie</label>
    <select id="geometry_type" name="geometry_type"
            class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 @error('geometry_type') border-red-500 @enderror">
        @foreach($geometryTypes as $geometryType)
            <option value="{{ $geometryType }}" @selected(old('geometry_type', $style->geometry_type ?? '') === $geometryType)>
                {{ $geometryType }}
            </option>
        @endforeach
    </select>
    @error('geometry_type')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
</div>

<div class="mt-4">
    <label class="block text-sm font-medium text-gray-700 mb-1" for="description">Description</label>
    <textarea id="description" name="description" rows="2"
              class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 @error('description') border-red-500 @enderror">{{ old('description', $style->description ?? '') }}</textarea>
    @error('description')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
</div>

<div class="mt-4">
    <label class="block text-sm font-medium text-gray-700 mb-1" for="sld_content">SLD XML</label>
    <textarea id="sld_content" name="sld_content" rows="20"
              class="w-full font-mono text-xs rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 @error('sld_content') border-red-500 @enderror">{{ old('sld_content', $style->sld_content ?? '') }}</textarea>
    @error('sld_content')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
</div>

<div class="mt-4 flex items-center gap-6">
    <label class="inline-flex items-center gap-2">
        <input type="hidden" name="is_default" value="0">
        <input type="checkbox" name="is_default" value="1" @checked(old('is_default', $style->is_default ?? false))
               class="rounded border-gray-300 text-blue-600 focus:ring-blue-500">
        <span class="text-sm text-gray-700">Style par defaut</span>
    </label>
    <label class="inline-flex items-center gap-2">
        <input type="hidden" name="is_active" value="0">
        <input type="checkbox" name="is_active" value="1" @checked(old('is_active', $style->is_active ?? true))
               class="rounded border-gray-300 text-blue-600 focus:ring-blue-500">
        <span class="text-sm text-gray-700">Actif</span>
    </label>
</div>

<div class="mt-6 flex items-center justify-between">
    <a href="{{ $isEdit ? route('admin.styles.show', $style) : route('admin.styles.index') }}"
       class="px-4 py-2 text-gray-700 bg-gray-200 rounded-lg hover:bg-gray-300 transition">Annuler</a>
    <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition">
        {{ $isEdit ? 'Mettre a jour' : 'Creer le style' }}
    </button>
</div>
