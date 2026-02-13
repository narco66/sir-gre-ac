@extends('layouts.admin')

@section('title', 'Modifier la permission')
@section('header', 'Modifier la permission')

@section('content')
<div class="max-w-3xl space-y-6">
    <div class="admin-card">
        <form method="POST" action="{{ route('admin.settings.permissions.update', $permission) }}" class="space-y-6">
            @csrf
            @method('PUT')

            <div>
                <label class="label" for="name">Nom de la permission</label>
                <input id="name" name="name" value="{{ old('name', $permission->name) }}" class="input @error('name') input-error @enderror" required>
                @error('name')
                    <p class="error-text">{{ $message }}</p>
                @enderror
            </div>

            <div class="flex items-center gap-3">
                <button type="submit" class="btn-primary">Enregistrer</button>
                <a href="{{ route('admin.settings.permissions.index') }}" class="btn-secondary">Annuler</a>
            </div>
        </form>
    </div>
</div>
@endsection
