@props(['item'])

<div class="card card-flat">
    <div class="flex items-center justify-between gap-3">
        <p class="text-xs text-slate-500">{{ $item['date'] }}</p>
        <span class="badge-soft">{{ $item['tag'] }}</span>
    </div>
    <h3 class="mt-3 text-base font-semibold text-slate-900">{{ $item['title'] }}</h3>
    <p class="mt-2 text-sm text-slate-600">{{ $item['summary'] }}</p>
</div>
