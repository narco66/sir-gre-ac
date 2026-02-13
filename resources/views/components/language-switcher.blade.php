@php
    $current = app()->getLocale();
    $locales = [
        'fr' => 'FR',
        'en' => 'EN',
        'pt' => 'PT',
        'es' => 'ES',
    ];
@endphp

<div class="flex items-center gap-1 text-xs">
    @foreach ($locales as $locale => $label)
        <a href="{{ route('lang.switch', $locale) }}"
            class="px-2 py-1 rounded border {{ $current === $locale ? 'border-ceeac-blue text-ceeac-blue bg-ceeac-blue-soft' : 'border-slate-200 text-slate-600 hover:text-ceeac-blue hover:border-ceeac-blue' }} focus-ring">
            {{ $label }}
        </a>
    @endforeach
</div>
