<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'SIR-GRE-AC') }}</title>

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans text-slate-900 antialiased bg-portal">
        <div class="min-h-screen flex flex-col">
            <header class="w-full py-6">
                <div class="mx-auto max-w-6xl px-4 sm:px-6 lg:px-8 flex items-center justify-between">
                    <a href="{{ route('home') }}" class="flex items-center gap-3 focus-ring">
                        <img src="{{ asset('images/logo-ceeac.png') }}" alt="CEEAC" class="h-9 w-auto" loading="lazy">
                        <span class="font-display text-sm sm:text-base tracking-wide text-slate-900">
                            SIR-GRE-AC
                        </span>
                    </a>
                    <a href="{{ route('home') }}" class="text-sm text-slate-600 hover:text-ceeac-blue">Retour au portail</a>
                </div>
            </header>

            <main class="flex-1 flex items-center justify-center px-4 sm:px-6 lg:px-8 pb-10">
                <div class="w-full max-w-lg">
                    <div class="card shadow-sm border border-slate-200">
                        {{ $slot }}
                    </div>
                </div>
            </main>
        </div>
    </body>
</html>
