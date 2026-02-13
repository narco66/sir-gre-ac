<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', __('portal.meta.default_title'))</title>
    <meta name="description" content="@yield('meta_description', __('portal.meta.default_description'))">
    <meta property="og:title" content="@yield('og_title', __('portal.meta.default_title'))">
    <meta property="og:description" content="@yield('og_description', __('portal.meta.default_description'))">
    <meta property="og:type" content="website">
    <meta property="og:locale" content="{{ app()->getLocale() }}">

    @php
        $useHot = false;
        $hotPath = public_path('hot');
        if (file_exists($hotPath)) {
            $hotUrl = trim(file_get_contents($hotPath));
            $parts = parse_url($hotUrl);
            $host = $parts['host'] ?? null;
            $port = $parts['port'] ?? 80;
            if ($host) {
                $socket = @fsockopen($host, $port, $errno, $errstr, 0.2);
                if ($socket) {
                    fclose($socket);
                    $useHot = true;
                }
            }
        }

        $manifest = [];
        $entry = null;
        if (! $useHot) {
            $manifestPath = public_path('build/manifest.json');
            if (file_exists($manifestPath)) {
                $manifest = json_decode(file_get_contents($manifestPath), true) ?: [];
                $entry = $manifest['resources/js/app.js'] ?? null;
            }
        }
    @endphp

    @if ($useHot)
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    @else
        @if ($entry && !empty($entry['css']))
            @foreach ($entry['css'] as $cssFile)
                <link rel="stylesheet" href="{{ asset('build/' . $cssFile) }}">
            @endforeach
        @elseif (isset($manifest['resources/css/app.css']['file']))
            <link rel="stylesheet" href="{{ asset('build/' . $manifest['resources/css/app.css']['file']) }}">
        @endif

        @if ($entry && !empty($entry['file']))
            <script type="module" src="{{ asset('build/' . $entry['file']) }}"></script>
        @endif
    @endif
    @stack('styles')
</head>
<body class="font-sans antialiased text-slate-900 bg-portal">
    <a href="#main" class="skip-link">Aller au contenu principal</a>

    <x-navbar />

    <main id="main" class="min-h-screen">
        @yield('content')
    </main>

    <x-footer />
    @stack('scripts')
</body>
</html>
