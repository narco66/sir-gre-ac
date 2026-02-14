<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', 'SIR-GRE-AC') - {{ config('app.name') }}</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=inter:400,500,600,700&display=swap" rel="stylesheet" />

    <!-- Scripts -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    @stack('styles')
</head>
<body class="font-sans antialiased text-slate-900 bg-portal admin-ui">
    <div class="min-h-screen flex admin-shell">
        <!-- Sidebar -->
        <aside class="w-72 admin-sidebar flex-shrink-0">
            <div class="p-6 border-b border-white/10">
                <a href="{{ route('home') }}" class="flex items-center gap-3">
                    <img src="{{ asset('images/logo-ceeac.png') }}" alt="CEEAC" class="h-9 w-auto">
                    <div>
                        <h1 class="text-lg font-semibold tracking-wide text-white">SIR-GRE-AC</h1>
                        <p class="text-xs text-white/60">Back-office institutionnel</p>
                    </div>
                </a>
            </div>

            <nav class="mt-4 overflow-y-auto px-3 pb-6" style="max-height: calc(100vh - 140px);">
                <ul class="space-y-1">
                    <!-- Tableau de bord -->
                    <li>
                        <a href="{{ route('dashboard') }}" class="admin-nav-link {{ request()->routeIs('dashboard') ? 'is-active' : '' }}">
                            <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path>
                            </svg>
                            Tableau de bord
                        </a>
                    </li>

                    <!-- DONNÉES -->
                    <li class="pt-5 pb-2 px-4">
                        <span class="admin-nav-section">Données</span>
                    </li>

                    <li>
                        <a href="{{ route('admin.datasets.index') }}" class="admin-nav-link {{ request()->routeIs('admin.datasets.*') ? 'is-active' : '' }}">
                            <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"></path>
                            </svg>
                            Datasets
                        </a>
                    </li>

                    <li>
                        <a href="{{ route('admin.stations.index') }}" class="admin-nav-link {{ request()->routeIs('admin.stations.*') ? 'is-active' : '' }}">
                            <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path>
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path>
                            </svg>
                            Stations
                        </a>
                    </li>

                    <li>
                        <a href="{{ route('admin.infrastructures.index') }}" class="admin-nav-link {{ request()->routeIs('admin.infrastructures.*') ? 'is-active' : '' }}">
                            <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path>
                            </svg>
                            Infrastructures
                        </a>
                    </li>

                    <li>
                        <a href="{{ route('admin.measurements.index') }}" class="admin-nav-link {{ request()->routeIs('admin.measurements.*') ? 'is-active' : '' }}">
                            <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path>
                            </svg>
                            Mesures
                        </a>
                    </li>

                    <!-- CARTOGRAPHIE -->
                    <li class="pt-5 pb-2 px-4">
                        <span class="admin-nav-section">Cartographie</span>
                    </li>

                    <li>
                        <a href="{{ route('states.index') }}" class="admin-nav-link {{ request()->routeIs('states.*') ? 'is-active' : '' }}">
                            <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 7h18M3 12h18M3 17h18"></path>
                            </svg>
                            Etats membres
                        </a>
                    </li>
                    @can('gis_layers.view_any')
                        <li>
                            <a href="{{ route('admin.gis-layers.index') }}" class="admin-nav-link {{ request()->routeIs('admin.gis-layers.*') ? 'is-active' : '' }}">
                                <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 20l-5.447-2.724A1 1 0 013 16.382V5.618a1 1 0 011.447-.894L9 7m0 13l6-3m-6 3V7m6 10l4.553 2.276A1 1 0 0021 18.382V7.618a1 1 0 00-.553-.894L15 4m0 13V4m0 0L9 7"></path>
                                </svg>
                                Couches SIG
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('admin.styles.index') }}" class="admin-nav-link {{ request()->routeIs('admin.styles.*') ? 'is-active' : '' }}">
                                <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M13 11l-3 3m0 0l-3-3m3 3V8"></path>
                                </svg>
                                Styles SLD
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('admin.styles-wizard.index') }}" class="admin-nav-link {{ request()->routeIs('admin.styles-wizard.*') ? 'is-active' : '' }}">
                                <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path>
                                </svg>
                                Wizard styles/couches
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('admin.layers.index') }}" class="admin-nav-link {{ request()->routeIs('admin.layers.*') ? 'is-active' : '' }}">
                                <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path>
                                </svg>
                                Catalogue couches
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('admin.layers.zoom-switch') }}" class="admin-nav-link {{ request()->routeIs('admin.layers.zoom-switch') ? 'is-active' : '' }}">
                                <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 7h7m0 0l-2-2m2 2l-2 2m13 8h-7m0 0l2-2m-2 2l2 2"></path>
                                </svg>
                                Bascule zoom
                            </a>
                        </li>
                    @endcan
                    @can('gis_layers.sync')
                        <li>
                            <a href="{{ route('admin.geoserver.index') }}" class="admin-nav-link {{ request()->routeIs('admin.geoserver.*') ? 'is-active' : '' }}">
                                <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 9l4-4 4 4m0 6l-4 4-4-4"></path>
                                </svg>
                                Services OGC
                            </a>
                        </li>
                    @endcan

                    @can('sync.manage')
                        <li>
                            <a href="{{ route('admin.sync.index') }}" class="admin-nav-link {{ request()->routeIs('admin.sync.*') ? 'is-active' : '' }}">
                                <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m14.356 2A8 8 0 006.343 6.343M20 20v-5h-.581m0 0a8.003 8.003 0 01-14.357 2m14.357-2H15"></path>
                                </svg>
                                Sync GeoServer
                            </a>
                        </li>
                    @endcan
                    <!-- GOUVERNANCE -->
                    <li class="pt-5 pb-2 px-4">
                        <span class="admin-nav-section">Gouvernance</span>
                    </li>

                    <li>
                        <a href="{{ route('admin.workflows.index') }}" class="admin-nav-link {{ request()->routeIs('admin.workflows.*') ? 'is-active' : '' }}">
                            <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01"></path>
                            </svg>
                            Workflows
                        </a>
                    </li>

                    <li>
                        <a href="{{ route('admin.imports.index') }}" class="admin-nav-link {{ request()->routeIs('admin.imports.*') ? 'is-active' : '' }}">
                            <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12"></path>
                            </svg>
                            Imports ETL
                        </a>
                    </li>

                    <li>
                        <a href="{{ route('admin.sig-imports.index') }}" class="admin-nav-link {{ request()->routeIs('admin.sig-imports.*') ? 'is-active' : '' }}">
                            <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                            </svg>
                            Imports SIG
                        </a>
                    </li>

                    <li>
                        <a href="{{ route('admin.referentiels.quality-rules') }}" class="admin-nav-link {{ request()->routeIs('admin.referentiels.quality-rules*') ? 'is-active' : '' }}">
                            <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                            </svg>
                            Règles qualité
                        </a>
                    </li>

                    <!-- RÉFÉRENTIELS -->
                    <li class="pt-5 pb-2 px-4">
                        <span class="admin-nav-section">Référentiels</span>
                    </li>

                    <li>
                        <a href="{{ route('admin.referentiels.countries') }}" class="admin-nav-link {{ request()->routeIs('admin.referentiels.countries*') ? 'is-active' : '' }}">
                            <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3.055 11H5a2 2 0 012 2v1a2 2 0 002 2 2 2 0 012 2v2.945M8 3.935V5.5A2.5 2.5 0 0010.5 8h.5a2 2 0 012 2 2 2 0 104 0 2 2 0 012-2h1.064M15 20.488V18a2 2 0 012-2h3.064M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                            </svg>
                            Pays
                        </a>
                    </li>

                    <li>
                        <a href="{{ route('admin.referentiels.basins') }}" class="admin-nav-link {{ request()->routeIs('admin.referentiels.basins*') ? 'is-active' : '' }}">
                            <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 18.657A8 8 0 016.343 7.343S7 9 9 10c0-2 .5-5 2.986-7C14 5 16.09 5.777 17.656 7.343A7.975 7.975 0 0120 13a7.975 7.975 0 01-2.343 5.657z"></path>
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.879 16.121A3 3 0 1012.015 11L11 14H9c0 .768.293 1.536.879 2.121z"></path>
                            </svg>
                            Bassins
                        </a>
                    </li>

                    <li>
                        <a href="{{ route('admin.referentiels.parameters') }}" class="admin-nav-link {{ request()->routeIs('admin.referentiels.parameters*') ? 'is-active' : '' }}">
                            <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 21a4 4 0 01-4-4V5a2 2 0 012-2h4a2 2 0 012 2v12a4 4 0 01-4 4zm0 0h12a2 2 0 002-2v-4a2 2 0 00-2-2h-2.343M11 7.343l1.657-1.657a2 2 0 012.828 0l2.829 2.829a2 2 0 010 2.828l-8.486 8.485M7 17h.01"></path>
                            </svg>
                            Paramètres
                        </a>
                    </li>

                    <li>
                        <a href="{{ route('admin.referentiels.units') }}" class="admin-nav-link {{ request()->routeIs('admin.referentiels.units*') ? 'is-active' : '' }}">
                            <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 7h6m0 10v-3m-3 3h.01M9 17h.01M9 14h.01M12 14h.01M15 11h.01M12 11h.01M9 11h.01M7 21h10a2 2 0 002-2V5a2 2 0 00-2-2H7a2 2 0 00-2 2v14a2 2 0 002 2z"></path>
                            </svg>
                            Unités
                        </a>
                    </li>

                    <!-- ADMINISTRATION -->
                    @can('access-admin')
                    <li class="pt-5 pb-2 px-4">
                        <span class="admin-nav-section">Administration</span>
                    </li>

                    <li>
                        <a href="{{ route('admin.settings.institutions.index') }}" class="admin-nav-link {{ request()->routeIs('admin.settings.institutions.*') ? 'is-active' : '' }}">
                            <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 14v3m4-3v3m4-3v3M3 21h18M3 10h18M3 7l9-4 9 4M4 10h16v11H4V10z"></path>
                            </svg>
                            Institutions
                        </a>
                    </li>

                    <li>
                        <a href="{{ route('admin.settings.institution-partners.index') }}" class="admin-nav-link {{ request()->routeIs('admin.settings.institution-partners.*') ? 'is-active' : '' }}">
                            <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5V4h-5M2 20h5V4H2m6 16h8M8 12h8M8 8h8"></path>
                            </svg>
                            Partenariats institutions
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('admin.settings.users.index') }}" class="admin-nav-link {{ request()->routeIs('admin.settings.users.*') ? 'is-active' : '' }}">
                            <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path>
                            </svg>
                            Utilisateurs
                        </a>
                    </li>

                    <li>
                        <a href="{{ route('admin.settings.roles.index') }}" class="admin-nav-link {{ request()->routeIs('admin.settings.roles.*') ? 'is-active' : '' }}">
                            <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                            </svg>
                            Rôles
                        </a>
                    </li>

                    <li>
                        <a href="{{ route('admin.settings.permissions.index') }}" class="admin-nav-link {{ request()->routeIs('admin.settings.permissions.*') ? 'is-active' : '' }}">
                            <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path>
                            </svg>
                            Permissions
                        </a>
                    </li>

                    <li>
                        <a href="{{ route('admin.audit.index') }}" class="admin-nav-link {{ request()->routeIs('admin.audit.*') ? 'is-active' : '' }}">
                            <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                            </svg>
                            Journal d'audit
                        </a>
                    </li>
                    @endcan
                </ul>
            </nav>
        </aside>

        <!-- Main Content -->
        <div class="flex-1 flex flex-col">
            <!-- Top Navigation -->
            <header class="px-6 pt-6">
                <div class="admin-card flex items-center justify-between">
                    <div>
                        <h2 class="text-xl font-semibold text-slate-900">@yield('header', 'Dashboard')</h2>
                        <p class="text-xs text-slate-500 mt-1">Administration & suivi opérationnel</p>
                    </div>

                    <div class="flex items-center space-x-4">
                        <!-- Retour au portail -->
                        <a href="{{ route('home') }}" class="text-slate-500 hover:text-ceeac-blue text-sm">
                            <svg class="w-5 h-5 inline mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"></path>
                            </svg>
                            Portail
                        </a>

                        <!-- User Dropdown -->
                        <div class="relative" x-data="{ open: false }">
                            <button @click="open = !open" class="btn-secondary inline-flex items-center gap-2">
                                <span>{{ auth()->user()->name }}</span>
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                                </svg>
                            </button>

                            <div x-show="open" @click.away="open = false" class="absolute right-0 mt-2 w-52 bg-white rounded-xl shadow-lg py-2 z-50 border border-slate-200">
                                <a href="{{ route('profile.edit') }}" class="block px-4 py-2 text-sm text-slate-700 hover:bg-slate-50">Profil</a>
                                <form method="POST" action="{{ route('logout') }}">
                                    @csrf
                                    <button type="submit" class="block w-full text-left px-4 py-2 text-sm text-slate-700 hover:bg-slate-50">
                                        Déconnexion
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </header>

            <!-- Page Content -->
            <main class="flex-1 p-6">
                <!-- Flash Messages -->
                @if (session('success'))
                    <div class="mb-4 alert-success" role="alert">
                        {{ session('success') }}
                    </div>
                @endif

                @if (session('error'))
                    <div class="mb-4 alert-error" role="alert">
                        {{ session('error') }}
                    </div>
                @endif

                @if (session('info'))
                    <div class="mb-4 alert-info" role="alert">
                        {{ session('info') }}
                    </div>
                @endif

                @yield('content')
            </main>

            <!-- Footer -->
            <footer class="px-6 py-6">
                <p class="text-xs text-slate-500 text-center">
                    &copy; {{ date('Y') }} Commission de la CEEAC - DATI | SIR-GRE-AC v{{ config('sirgre.version', '1.0.0') }}
                </p>
            </footer>
        </div>
    </div>

    @stack('scripts')
</body>
</html>



