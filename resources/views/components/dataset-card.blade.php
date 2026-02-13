@props(['dataset'])

<a href="{{ route('catalogue.show', $dataset['slug']) }}" class="card card-hover">
    <div class="flex items-start justify-between gap-4">
        <div>
            <p class="text-xs uppercase tracking-wide text-slate-500">{{ $dataset['theme'] }}</p>
            <h3 class="mt-2 text-lg font-semibold text-slate-900">{{ $dataset['title'] }}</h3>
            <p class="mt-2 text-sm text-slate-600">{{ $dataset['summary'] }}</p>
        </div>
        <span class="badge-soft">{{ $dataset['status'] }}</span>
    </div>
    <div class="mt-4 flex flex-wrap gap-2 text-xs text-slate-500">
        <span class="badge-outline">{{ $dataset['license'] }}</span>
        <span class="badge-outline">{{ $dataset['coverage'] }}</span>
        <span class="badge-outline">{{ $dataset['updated_at'] }}</span>
    </div>
</a>
