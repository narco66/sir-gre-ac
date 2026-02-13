@extends('layouts.admin')

@section('title', 'Nouvelle permission')
@section('header', 'Créer une permission')

@section('content')
<div class="max-w-3xl space-y-6">
    <div class="admin-card">
        <form method="POST" action="{{ route('admin.settings.permissions.store') }}" class="space-y-6">
            @csrf

            <div>
                <label class="label" for="name">Nom de la permission</label>
                <input id="name" name="name" value="{{ old('name') }}" class="input @error('name') input-error @enderror" required>
                @error('name')
                    <p class="error-text">{{ $message }}</p>
                @enderror
            </div>

            <div class="flex items-center gap-3">
                <button type="submit" class="btn-primary">Créer</button>
                <a href="{{ route('admin.settings.permissions.index') }}" class="btn-secondary">Annuler</a>
            </div>
        </form>
    </div>
</div>
@endsection
