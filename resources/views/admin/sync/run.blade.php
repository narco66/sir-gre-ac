@extends('layouts.admin')

@section('title', 'Run '.$run->id)
@section('header', 'Suivi sync '.$run->country_code)

@section('content')
<div class="space-y-6" data-sync-run data-run-id="{{ $run->id }}" data-status-url="{{ route('api.sync.runs.status', ['run' => $run->id]) }}">
    <div class="bg-white rounded-lg border border-slate-200 p-4 grid md:grid-cols-3 gap-4">
        <div><p class="text-xs text-slate-500">Run ID</p><p class="font-mono text-sm">{{ $run->id }}</p></div>
        <div><p class="text-xs text-slate-500">Statut</p><p id="run-status" class="font-semibold">{{ $run->status }}</p></div>
        <div><p class="text-xs text-slate-500">Progression</p><p><span id="run-done">{{ $run->done_layers }}</span> / <span id="run-total">{{ $run->total_layers }}</span></p></div>
    </div>

    <div class="bg-white rounded-lg border border-slate-200 p-4 grid sm:grid-cols-2 lg:grid-cols-5 gap-4 text-sm">
        <div><p class="text-slate-500">Features</p><p id="stat-features" class="font-semibold">{{ number_format($run->total_features) }}</p></div>
        <div><p class="text-slate-500">Insérés</p><p id="stat-inserted" class="font-semibold">{{ number_format($run->inserted) }}</p></div>
        <div><p class="text-slate-500">MAJ</p><p id="stat-updated" class="font-semibold">{{ number_format($run->updated) }}</p></div>
        <div><p class="text-slate-500">Ignorés</p><p id="stat-skipped" class="font-semibold">{{ number_format($run->skipped) }}</p></div>
        <div><p class="text-slate-500">Supprimés</p><p id="stat-deleted" class="font-semibold">{{ number_format($run->deleted) }}</p></div>
    </div>

    <div class="bg-white rounded-lg border border-slate-200 overflow-hidden">
        <table class="min-w-full divide-y divide-slate-200" id="run-items-table">
            <thead class="bg-slate-50">
            <tr>
                <th class="px-4 py-3 text-left text-xs uppercase text-slate-500">Thème</th>
                <th class="px-4 py-3 text-left text-xs uppercase text-slate-500">Layer</th>
                <th class="px-4 py-3 text-left text-xs uppercase text-slate-500">Statut</th>
                <th class="px-4 py-3 text-left text-xs uppercase text-slate-500">Fetched</th>
                <th class="px-4 py-3 text-left text-xs uppercase text-slate-500">Inserted</th>
                <th class="px-4 py-3 text-left text-xs uppercase text-slate-500">Updated</th>
                <th class="px-4 py-3 text-left text-xs uppercase text-slate-500">Errors</th>
            </tr>
            </thead>
            <tbody class="divide-y divide-slate-200">
            @foreach($run->items as $item)
                <tr>
                    <td class="px-4 py-3 text-sm">{{ $item->source?->theme }}</td>
                    <td class="px-4 py-3 text-sm">{{ $item->source?->layer_name }}</td>
                    <td class="px-4 py-3 text-sm">{{ $item->status }}</td>
                    <td class="px-4 py-3 text-sm">{{ $item->fetched }}</td>
                    <td class="px-4 py-3 text-sm">{{ $item->inserted }}</td>
                    <td class="px-4 py-3 text-sm">{{ $item->updated }}</td>
                    <td class="px-4 py-3 text-xs text-red-700">{{ is_array($item->errors_json) ? implode('; ', $item->errors_json) : '' }}</td>
                </tr>
            @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection

@push('scripts')
<script>
(() => {
    const root = document.querySelector('[data-sync-run]');
    if (!root) return;

    const url = root.dataset.statusUrl;

    const refresh = async () => {
        const response = await fetch(url, {headers: {'X-Requested-With': 'XMLHttpRequest'}});
        if (!response.ok) return;
        const data = await response.json();

        document.getElementById('run-status').textContent = data.status;
        document.getElementById('run-done').textContent = data.done_layers;
        document.getElementById('run-total').textContent = data.total_layers;
        document.getElementById('stat-features').textContent = data.total_features;
        document.getElementById('stat-inserted').textContent = data.inserted;
        document.getElementById('stat-updated').textContent = data.updated;
        document.getElementById('stat-skipped').textContent = data.skipped;
        document.getElementById('stat-deleted').textContent = data.deleted;

        const tbody = document.querySelector('#run-items-table tbody');
        tbody.innerHTML = '';
        data.items.forEach((item) => {
            const tr = document.createElement('tr');
            tr.className = 'divide-y divide-slate-200';
            tr.innerHTML = `
                <td class="px-4 py-3 text-sm">${item.theme ?? ''}</td>
                <td class="px-4 py-3 text-sm">${item.layer ?? ''}</td>
                <td class="px-4 py-3 text-sm">${item.status ?? ''}</td>
                <td class="px-4 py-3 text-sm">${item.fetched ?? 0}</td>
                <td class="px-4 py-3 text-sm">${item.inserted ?? 0}</td>
                <td class="px-4 py-3 text-sm">${item.updated ?? 0}</td>
                <td class="px-4 py-3 text-xs text-red-700">${Array.isArray(item.errors) ? item.errors.join('; ') : ''}</td>
            `;
            tbody.appendChild(tr);
        });

        if (!['SUCCESS', 'FAILED', 'PARTIAL'].includes(data.status)) {
            window.setTimeout(refresh, 3000);
        }
    };

    window.setTimeout(refresh, 1200);
})();
</script>
@endpush
