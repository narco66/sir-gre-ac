@props(['label', 'value', 'trend'])

<div class="card card-stat">
    <p class="text-xs uppercase tracking-wide text-slate-500">{{ $label }}</p>
    <p class="mt-2 text-3xl font-display text-slate-900">{{ $value }}</p>
    <p class="mt-1 text-xs text-slate-500">{{ $trend }}</p>
</div>
