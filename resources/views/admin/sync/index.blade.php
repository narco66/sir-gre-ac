@extends('layouts.admin')

@section('title', 'Sync GeoServer')
@section('header', 'Synchronisation GeoServer')

@section('content')
<div class="space-y-6">
    <div class="bg-white rounded-lg border border-slate-200 overflow-hidden">
        <table class="min-w-full divide-y divide-slate-200">
            <thead class="bg-slate-50">
                <tr>
                    <th class="px-6 py-3 text-left text-xs font-medium text-slate-500 uppercase">Pays</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-slate-500 uppercase">Dernière synchro</th>
                    <th class="px-6 py-3 text-right text-xs font-medium text-slate-500 uppercase">Action</th>
                </tr>
            </thead>
            <tbody class="bg-white divide-y divide-slate-200">
                @foreach($countries as $country)
                    @php
                        $last = $lastRuns[$country->code_iso2] ?? null;
                    @endphp
                    <tr>
                        <td class="px-6 py-4 text-sm text-slate-900">{{ $country->name }} ({{ $country->code_iso2 }})</td>
                        <td class="px-6 py-4 text-sm text-slate-600">{{ $last?->latest_created_at ? \Carbon\Carbon::parse($last->latest_created_at)->format('d/m/Y H:i') : 'Jamais' }}</td>
                        <td class="px-6 py-4 text-right">
                            <a href="{{ route('admin.sync.country', ['country' => strtolower($country->code_iso2)]) }}" class="inline-flex items-center px-3 py-2 rounded-md bg-blue-600 text-white hover:bg-blue-700">
                                Ouvrir
                            </a>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection
