@extends('layouts.admin')

@section('title', 'Rôles')
@section('header', 'Gestion des rôles')

@section('content')
<div class="space-y-6">
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <p class="text-sm text-slate-600">Définissez les rôles et leurs périmètres d’accès.</p>
        <a href="{{ route('admin.settings.roles.create') }}" class="btn-primary">Nouveau rôle</a>
    </div>

    <div class="admin-card">
        <form method="GET" class="flex flex-col sm:flex-row gap-3 items-end">
            <div class="flex-1">
                <label class="label">Recherche</label>
                <input type="text" name="search" value="{{ request('search') }}" class="input" placeholder="Nom du rôle...">
            </div>
            <button type="submit" class="btn-secondary">Filtrer</button>
        </form>
    </div>

    <div class="admin-card p-0 overflow-hidden">
        <table class="min-w-full divide-y divide-slate-200 text-sm">
            <thead class="bg-slate-50">
                <tr>
                    <th class="px-6 py-3 text-left font-semibold text-slate-600">Rôle</th>
                    <th class="px-6 py-3 text-left font-semibold text-slate-600">Créé le</th>
                    <th class="px-6 py-3 text-right font-semibold text-slate-600">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse($roles as $role)
                    <tr class="hover:bg-slate-50">
                        <td class="px-6 py-4 font-medium text-slate-900">{{ $role->name }}</td>
                        <td class="px-6 py-4 text-slate-500">{{ $role->created_at?->format('d/m/Y') }}</td>
                        <td class="px-6 py-4 text-right">
                            <a href="{{ route('admin.settings.roles.edit', $role) }}" class="text-ceeac-blue hover:underline">Modifier</a>
                            <form method="POST" action="{{ route('admin.settings.roles.destroy', $role) }}" class="inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="ml-3 text-red-600 hover:underline" onclick="return confirm('Supprimer ce rôle ?')">Supprimer</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="3" class="px-6 py-10 text-center text-slate-500">Aucun rôle trouvé.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
        @if($roles->hasPages())
            <div class="px-6 py-4 border-t border-slate-200">
                {{ $roles->links() }}
            </div>
        @endif
    </div>
</div>
@endsection
