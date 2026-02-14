@extends('layouts.admin')

@section('title', 'Services OGC')
@section('header', 'Administration GeoServer')

@section('content')
    <div class="space-y-6">
        <div class="bg-white rounded-xl shadow-sm border border-slate-200 p-6">
            <div class="flex items-center justify-between mb-4">
                <h3 class="text-lg font-semibold text-slate-900">Healthcheck plateforme</h3>
                <span class="px-3 py-1 rounded-full text-xs font-medium {{ $health['status'] === 'ok' ? 'bg-emerald-100 text-emerald-800' : 'bg-amber-100 text-amber-800' }}">
                    {{ strtoupper($health['status']) }}
                </span>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-3 text-sm">
                <div class="rounded-lg border border-slate-200 px-3 py-2">
                    <p class="text-slate-500">Services OGC</p>
                    <p class="font-semibold text-slate-800">{{ $health['ogc']['services_up'] }}/{{ $health['ogc']['services_total'] }}</p>
                </div>
                <div class="rounded-lg border border-slate-200 px-3 py-2">
                    <p class="text-slate-500">Base de donnees</p>
                    <p class="font-semibold {{ ($health['database']['ok'] ?? false) ? 'text-emerald-700' : 'text-rose-700' }}">
                        {{ ($health['database']['ok'] ?? false) ? 'OK' : 'KO' }}
                    </p>
                </div>
                <div class="rounded-lg border border-slate-200 px-3 py-2">
                    <p class="text-slate-500">Queue</p>
                    <p class="font-semibold {{ ($health['queue']['ok'] ?? false) ? 'text-emerald-700' : 'text-rose-700' }}">
                        {{ ($health['queue']['ok'] ?? false) ? 'OK' : 'KO' }}
                    </p>
                </div>
            </div>
            <div class="mt-3 text-xs text-slate-500">
                Dernier controle: {{ $health['checked_at'] ?? '-' }}
                <span class="mx-1">|</span>
                Endpoint JSON: <code>{{ route('admin.geoserver.health') }}</code>
            </div>
        </div>

        <div class="bg-white rounded-xl shadow-sm border border-slate-200 overflow-hidden">
            <table class="min-w-full divide-y divide-slate-200">
                <thead class="bg-slate-50">
                    <tr>
                        <th class="px-4 py-3 text-left text-xs font-semibold text-slate-600 uppercase">Service</th>
                        <th class="px-4 py-3 text-left text-xs font-semibold text-slate-600 uppercase">Endpoint</th>
                        <th class="px-4 py-3 text-left text-xs font-semibold text-slate-600 uppercase">Version</th>
                        <th class="px-4 py-3 text-left text-xs font-semibold text-slate-600 uppercase">État</th>
                        <th class="px-4 py-3 text-left text-xs font-semibold text-slate-600 uppercase">Couches</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @foreach($endpoints as $service => $endpoint)
                        @php $check = $health['ogc']['checks'][$service] ?? []; @endphp
                        <tr>
                            <td class="px-4 py-3 text-sm font-medium text-slate-900 uppercase">{{ $service }}</td>
                            <td class="px-4 py-3 text-sm text-slate-700 break-all">{{ $endpoint['url'] }}</td>
                            <td class="px-4 py-3 text-sm text-slate-700">{{ $endpoint['version'] }}</td>
                            <td class="px-4 py-3 text-sm">
                                @if(($check['ok'] ?? false) === true)
                                    <span class="text-emerald-700 font-medium">OK</span>
                                @else
                                    <span class="text-rose-700 font-medium">KO</span>
                                @endif
                            </td>
                            <td class="px-4 py-3 text-sm text-slate-700">{{ $check['layers_count'] ?? '-' }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
@endsection
