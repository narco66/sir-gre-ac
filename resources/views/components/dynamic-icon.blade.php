@php
    $icon = $name ?? 'document';
    $classes = $attributes->get('class', 'w-5 h-5');
@endphp

@switch($icon)
    @case('database')
        <svg class="{{ $classes }}" viewBox="0 0 24 24" fill="none" stroke="currentColor" aria-hidden="true">
            <ellipse cx="12" cy="5" rx="8" ry="3" stroke-width="1.5"></ellipse>
            <path d="M4 5v6c0 1.7 3.6 3 8 3s8-1.3 8-3V5" stroke-width="1.5"></path>
            <path d="M4 11v6c0 1.7 3.6 3 8 3s8-1.3 8-3v-6" stroke-width="1.5"></path>
        </svg>
        @break
    @case('map')
        <svg class="{{ $classes }}" viewBox="0 0 24 24" fill="none" stroke="currentColor" aria-hidden="true">
            <path d="M9 6l-5 2v12l5-2 6 2 5-2V6l-5 2-6-2z" stroke-width="1.5"></path>
            <path d="M9 6v12m6-10v12" stroke-width="1.5"></path>
        </svg>
        @break
    @case('chart')
        <svg class="{{ $classes }}" viewBox="0 0 24 24" fill="none" stroke="currentColor" aria-hidden="true">
            <path d="M4 19h16" stroke-width="1.5"></path>
            <path d="M7 16V9m5 7V5m5 11v-6" stroke-width="1.5"></path>
        </svg>
        @break
    @case('api')
        <svg class="{{ $classes }}" viewBox="0 0 24 24" fill="none" stroke="currentColor" aria-hidden="true">
            <path d="M8 7l-4 5 4 5M16 7l4 5-4 5" stroke-width="1.5"></path>
            <path d="M10 19l4-14" stroke-width="1.5"></path>
        </svg>
        @break
    @case('settings')
        <svg class="{{ $classes }}" viewBox="0 0 24 24" fill="none" stroke="currentColor" aria-hidden="true">
            <path d="M12 8a4 4 0 100 8 4 4 0 000-8z" stroke-width="1.5"></path>
            <path d="M19 12a7 7 0 01-.1 1l2.1 1.6-2 3.4-2.5-1a7.2 7.2 0 01-1.7 1l-.4 2.6H9.6l-.4-2.6a7.2 7.2 0 01-1.7-1l-2.5 1-2-3.4L5.1 13a7 7 0 010-2L3 9.4 5 6l2.5 1a7.2 7.2 0 011.7-1L9.6 3h4.8l.4 2.6a7.2 7.2 0 011.7 1L19 6l2 3.4-2.1 1.6c.1.3.1.7.1 1z" stroke-width="1.5"></path>
        </svg>
        @break
    @case('shield')
        <svg class="{{ $classes }}" viewBox="0 0 24 24" fill="none" stroke="currentColor" aria-hidden="true">
            <path d="M12 3l7 3v5c0 5-3.5 8-7 10-3.5-2-7-5-7-10V6l7-3z" stroke-width="1.5"></path>
            <path d="M9 12l2 2 4-4" stroke-width="1.5"></path>
        </svg>
        @break
    @case('lock')
        <svg class="{{ $classes }}" viewBox="0 0 24 24" fill="none" stroke="currentColor" aria-hidden="true">
            <rect x="5" y="11" width="14" height="10" rx="2" stroke-width="1.5"></rect>
            <path d="M8 11V8a4 4 0 118 0v3" stroke-width="1.5"></path>
        </svg>
        @break
    @case('globe')
        <svg class="{{ $classes }}" viewBox="0 0 24 24" fill="none" stroke="currentColor" aria-hidden="true">
            <circle cx="12" cy="12" r="9" stroke-width="1.5"></circle>
            <path d="M3 12h18M12 3a12 12 0 010 18M12 3a12 12 0 000 18" stroke-width="1.5"></path>
        </svg>
        @break
    @case('upload')
        <svg class="{{ $classes }}" viewBox="0 0 24 24" fill="none" stroke="currentColor" aria-hidden="true">
            <path d="M12 16V4" stroke-width="1.5"></path>
            <path d="M8 8l4-4 4 4" stroke-width="1.5"></path>
            <path d="M4 20h16" stroke-width="1.5"></path>
        </svg>
        @break
    @case('download')
        <svg class="{{ $classes }}" viewBox="0 0 24 24" fill="none" stroke="currentColor" aria-hidden="true">
            <path d="M12 4v12" stroke-width="1.5"></path>
            <path d="M8 12l4 4 4-4" stroke-width="1.5"></path>
            <path d="M4 20h16" stroke-width="1.5"></path>
        </svg>
        @break
    @case('users')
        <svg class="{{ $classes }}" viewBox="0 0 24 24" fill="none" stroke="currentColor" aria-hidden="true">
            <path d="M16 11a4 4 0 10-8 0 4 4 0 008 0z" stroke-width="1.5"></path>
            <path d="M4 20a8 8 0 0116 0" stroke-width="1.5"></path>
        </svg>
        @break
    @case('check')
        <svg class="{{ $classes }}" viewBox="0 0 24 24" fill="none" stroke="currentColor" aria-hidden="true">
            <path d="M5 13l4 4L19 7" stroke-width="1.5"></path>
        </svg>
        @break
    @default
        <svg class="{{ $classes }}" viewBox="0 0 24 24" fill="none" stroke="currentColor" aria-hidden="true">
            <path d="M7 4h7l5 5v11a2 2 0 01-2 2H7a2 2 0 01-2-2V6a2 2 0 012-2z" stroke-width="1.5"></path>
            <path d="M14 4v5h5" stroke-width="1.5"></path>
        </svg>
@endswitch
