@props(['title', 'subtitle' => null])

<div class="space-y-2">
    <h2 class="text-2xl sm:text-3xl font-display text-slate-900">{{ $title }}</h2>
    @if ($subtitle)
        <p class="text-sm sm:text-base text-slate-600">{{ $subtitle }}</p>
    @endif
</div>
