@extends('layouts.admin')

@section('title', 'Styles SIG')
@section('header', 'Gestion des styles SLD')

@section('content')
    <div class="space-y-6">
        <div class="flex items-center justify-between">
            <form method="GET" class="flex items-center gap-3">
                <input type="text" name="q" value="{{ request('q') }}" placeholder="Rechercher un style..."
                       class="w-80 rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                <button type="submit" class="px-4 py-2 bg-slate-700 text-white rounded-lg hover:bg-slate-800 transition">Filtrer</button>
            </form>
            @can('gis_layers.update')
                <a href="{{ route('admin.styles.create') }}" class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition">Nouveau style</a>
            @endcan
        </div>

        <div class="bg-white rounded-lg shadow border border-gray-200 overflow-hidden">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Code</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Nom</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Geom</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Versions</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Etat</th>
                        <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @forelse($styles as $style)
                        <tr>
                            <td class="px-6 py-3 text-sm font-mono text-gray-700">{{ $style->code }}</td>
                            <td class="px-6 py-3 text-sm text-gray-900">{{ $style->name }}</td>
                            <td class="px-6 py-3 text-sm text-gray-700">{{ $style->geometry_type }}</td>
                            <td class="px-6 py-3 text-sm text-gray-700">{{ $style->versions_count }}</td>
                            <td class="px-6 py-3 text-sm">
                                @if($style->is_active)
                                    <span class="text-emerald-700">Actif</span>
                                @else
                                    <span class="text-rose-700">Inactif</span>
                                @endif
                            </td>
                            <td class="px-6 py-3 text-sm text-right">
                                <a href="{{ route('admin.styles.show', $style) }}" class="text-blue-600 hover:text-blue-800">Voir</a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-6 py-10 text-center text-sm text-gray-500">Aucun style configure.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{ $styles->links() }}
    </div>
@endsection
