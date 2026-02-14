@extends('layouts.admin')

@section('title', 'Imports SIG')
@section('header', 'Import SIG (PostGIS -> GeoServer)')

@section('content')
    <div class="space-y-6">
        <div class="flex justify-end">
            @can('imports.create')
                <a href="{{ route('admin.sig-imports.create') }}" class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700">
                    Nouvel import SIG
                </a>
            @endcan
        </div>

        <div class="bg-white rounded-xl shadow-sm border border-slate-200 overflow-hidden">
            <table class="min-w-full divide-y divide-slate-200">
                <thead class="bg-slate-50">
                    <tr>
                        <th class="px-4 py-3 text-left text-xs font-semibold text-slate-600 uppercase">Source</th>
                        <th class="px-4 py-3 text-left text-xs font-semibold text-slate-600 uppercase">Pays</th>
                        <th class="px-4 py-3 text-left text-xs font-semibold text-slate-600 uppercase">Type</th>
                        <th class="px-4 py-3 text-left text-xs font-semibold text-slate-600 uppercase">Date collecte</th>
                        <th class="px-4 py-3 text-left text-xs font-semibold text-slate-600 uppercase">Statut</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($imports as $import)
                        <tr>
                            <td class="px-4 py-3 text-sm text-slate-900">{{ $import->source_name }}</td>
                            <td class="px-4 py-3 text-sm text-slate-700">{{ $import->country?->name ?? 'Global' }}</td>
                            <td class="px-4 py-3 text-sm text-slate-700">{{ $import->data_type }}</td>
                            <td class="px-4 py-3 text-sm text-slate-700">{{ $import->collected_at?->format('d/m/Y') ?? '-' }}</td>
                            <td class="px-4 py-3 text-sm text-slate-700">{{ strtoupper($import->status) }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-4 py-8 text-center text-sm text-slate-500">Aucun import SIG.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{ $imports->links() }}
    </div>
@endsection
