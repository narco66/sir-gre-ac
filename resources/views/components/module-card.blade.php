@props(['title', 'description', 'route'])

<a href="{{ route($route) }}" class="card card-hover group">
    <div class="flex items-start justify-between gap-3">
        <div>
            <h3 class="text-lg font-semibold text-slate-900 group-hover:text-ceeac-blue">{{ $title }}</h3>
            <p class="mt-2 text-sm text-slate-600">{{ $description }}</p>
        </div>
        <span class="badge-cta">{{ __('portal.ui.explorer') }}</span>
    </div>
</a>
