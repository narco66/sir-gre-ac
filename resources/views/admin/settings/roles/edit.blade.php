@extends('layouts.admin')

@section('title', 'Modifier le rôle')
@section('header', 'Modifier le rôle')

@section('content')
<div class="max-w-4xl space-y-6">
    <div class="admin-card">
        <form method="POST" action="{{ route('admin.settings.roles.update', $role) }}" class="space-y-6">
            @csrf
            @method('PUT')

            <div>
                <label class="label" for="name">Nom du rôle</label>
                <input id="name" name="name" value="{{ old('name', $role->name) }}" class="input @error('name') input-error @enderror" required>
                @error('name')
                    <p class="error-text">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <p class="label">Permissions</p>
                <div class="mt-3 grid sm:grid-cols-2 lg:grid-cols-3 gap-3">
                    @foreach($permissions as $permission)
                        <label class="flex items-center gap-2 text-sm text-slate-700 bg-slate-50 border border-slate-200 rounded-lg px-3 py-2">
                            <input type="checkbox" name="permissions[]" value="{{ $permission->name }}"
                                class="rounded border-slate-300 text-ceeac-blue focus:ring-ceeac-blue"
                                {{ in_array($permission->name, old('permissions', $role->permissions->pluck('name')->all())) ? 'checked' : '' }}>
                            <span>{{ $permission->name }}</span>
                        </label>
                    @endforeach
                </div>
                @error('permissions')
                    <p class="error-text">{{ $message }}</p>
                @enderror
            </div>

            <div class="flex items-center gap-3">
                <button type="submit" class="btn-primary">Enregistrer</button>
                <a href="{{ route('admin.settings.roles.index') }}" class="btn-secondary">Annuler</a>
            </div>
        </form>
    </div>
</div>
@endsection
