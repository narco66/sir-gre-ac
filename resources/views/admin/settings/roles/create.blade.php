@extends('layouts.admin')

@section('title', 'Nouveau rôle')
@section('header', 'Créer un rôle')

@section('content')
<div class="max-w-4xl space-y-6">
    <div class="admin-card">
        <form method="POST" action="{{ route('admin.settings.roles.store') }}" class="space-y-6">
            @csrf

            <div>
                <label class="label" for="name">Nom du rôle</label>
                <input id="name" name="name" value="{{ old('name') }}" class="input @error('name') input-error @enderror" required>
                @error('name')
                    <p class="error-text">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <p class="label">Permissions</p>
                <div class="mt-3 grid sm:grid-cols-2 lg:grid-cols-3 gap-3">
                    @foreach($permissions as $permission)
                        <label class="flex items-center gap-2 text-sm text-slate-700 bg-slate-50 border border-slate-200 rounded-lg px-3 py-2">
                            <input type="checkbox" name="permissions[]" value="{{ $permission->name }}" class="rounded border-slate-300 text-ceeac-blue focus:ring-ceeac-blue">
                            <span>{{ $permission->name }}</span>
                        </label>
                    @endforeach
                </div>
                @error('permissions')
                    <p class="error-text">{{ $message }}</p>
                @enderror
            </div>

            <div class="flex items-center gap-3">
                <button type="submit" class="btn-primary">Créer</button>
                <a href="{{ route('admin.settings.roles.index') }}" class="btn-secondary">Annuler</a>
            </div>
        </form>
    </div>
</div>
@endsection
