@extends('layouts.admin')

@section('title', 'Sync '.$country->code_iso2)
@section('header', 'Sync '.$country->name)

@section('content')
<div class="space-y-6">
    <div class="flex items-center justify-between">
        <div>
            <p class="text-sm text-slate-500">Pays {{ $country->name }} ({{ $country->code_iso2 }})</p>
            <p class="text-xs text-slate-500 mt-1">Sources configurées: {{ $sources->count() }}</p>
        </div>
        <form method="POST" action="{{ route('admin.sync.run.start', ['country' => strtolower($country->code_iso2)]) }}" onsubmit="return confirm('Lancer la synchronisation maintenant ?');">
            @csrf
            <button type="submit" class="inline-flex items-center px-4 py-2 rounded-md text-white {{ $runningRun ? 'bg-slate-400 cursor-not-allowed' : 'bg-green-600 hover:bg-green-700' }}" {{ $runningRun ? 'disabled' : '' }}>
                Synchroniser maintenant
            </button>
        </form>
    </div>

    @if($runningRun)
        <div class="alert-info">
            Une synchronisation est déjà en cours. <a class="underline" href="{{ route('admin.sync.run', ['run' => $runningRun->id]) }}">Suivre le run</a>
        </div>
    @endif

    <div class="bg-white rounded-lg border border-slate-200 overflow-hidden">
        <table class="min-w-full divide-y divide-slate-200">
            <thead class="bg-slate-50">
            <tr>
                <th class="px-4 py-3 text-left text-xs uppercase text-slate-500">Thème</th>
                <th class="px-4 py-3 text-left text-xs uppercase text-slate-500">Layer</th>
                <th class="px-4 py-3 text-left text-xs uppercase text-slate-500">Service</th>
                <th class="px-4 py-3 text-left text-xs uppercase text-slate-500">Stratégie</th>
                <th class="px-4 py-3 text-left text-xs uppercase text-slate-500">Incremental field</th>
                <th class="px-4 py-3 text-left text-xs uppercase text-slate-500">Actif</th>
            </tr>
            </thead>
            <tbody class="divide-y divide-slate-200">
            @forelse($sources as $source)
                <tr>
                    <td class="px-4 py-3 text-sm text-slate-700">{{ $source->theme }}</td>
                    <td class="px-4 py-3 text-sm text-slate-700">{{ $source->qualifiedLayerName() }}</td>
                    <td class="px-4 py-3 text-sm text-slate-700">{{ $source->service_type }}</td>
                    <td class="px-4 py-3 text-sm text-slate-700">{{ $source->strategy }}</td>
                    <td class="px-4 py-3 text-sm text-slate-700">{{ $source->incremental_field ?: '-' }}</td>
                    <td class="px-4 py-3 text-sm">{!! $source->enabled ? '<span class="text-green-700">Oui</span>' : '<span class="text-red-700">Non</span>' !!}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" class="px-4 py-8 text-center text-sm text-slate-500">Aucune source configurée pour ce pays.</td>
                </tr>
            @endforelse
            </tbody>
        </table>
    </div>

    <div class="bg-white rounded-lg border border-slate-200 overflow-hidden">
        <div class="px-4 py-3 border-b border-slate-200 font-semibold text-slate-900">Derniers runs</div>
        <table class="min-w-full divide-y divide-slate-200">
            <thead class="bg-slate-50">
            <tr>
                <th class="px-4 py-3 text-left text-xs uppercase text-slate-500">Run ID</th>
                <th class="px-4 py-3 text-left text-xs uppercase text-slate-500">Statut</th>
                <th class="px-4 py-3 text-left text-xs uppercase text-slate-500">Début</th>
                <th class="px-4 py-3 text-left text-xs uppercase text-slate-500">Fin</th>
                <th class="px-4 py-3 text-right text-xs uppercase text-slate-500">Action</th>
            </tr>
            </thead>
            <tbody class="divide-y divide-slate-200">
            @forelse($runs as $run)
                <tr>
                    <td class="px-4 py-3 text-sm text-slate-700 font-mono">{{ $run->id }}</td>
                    <td class="px-4 py-3 text-sm text-slate-700">{{ $run->status }}</td>
                    <td class="px-4 py-3 text-sm text-slate-700">{{ optional($run->started_at)->format('d/m/Y H:i:s') ?: '-' }}</td>
                    <td class="px-4 py-3 text-sm text-slate-700">{{ optional($run->ended_at)->format('d/m/Y H:i:s') ?: '-' }}</td>
                    <td class="px-4 py-3 text-right"><a class="text-blue-600 hover:underline" href="{{ route('admin.sync.run', ['run' => $run->id]) }}">Suivre</a></td>
                </tr>
            @empty
                <tr>
                    <td colspan="5" class="px-4 py-8 text-center text-sm text-slate-500">Aucun run.</td>
                </tr>
            @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
