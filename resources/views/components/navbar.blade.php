@php
    $items = \App\Services\PublicData::navItems();
@endphp

<header class="sticky top-0 z-50 bg-white/90 backdrop-blur border-b border-slate-200">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <div class="flex items-center justify-between h-16">
            <a href="{{ route('home') }}" class="flex items-center gap-3 focus-ring">
                <img src="{{ asset('images/logo-ceeac.png') }}" alt="CEEAC" class="h-9 w-auto" loading="lazy">
                <span class="font-display text-sm sm:text-base tracking-wide text-slate-900">
                    SIR-GRE-AC
                </span>
            </a>

            <nav class="hidden lg:flex items-center gap-6 text-sm font-medium">
                @foreach ($items as $item)
                    <a href="{{ route($item['route']) }}"
                        class="{{ request()->routeIs($item['route']) ? 'text-ceeac-blue' : 'text-slate-700' }} hover:text-ceeac-blue focus-ring rounded">
                        {{ $item['label'] }}
                    </a>
                @endforeach
            </nav>

            <div class="hidden lg:flex items-center gap-3">
                <x-language-switcher />
                @auth
                    <div class="relative" x-data="{ open: false }">
                        <button @click="open = !open" class="btn-secondary inline-flex items-center gap-2">
                            Compte
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                            </svg>
                        </button>
                        <div x-show="open" @click.away="open = false" class="absolute right-0 mt-2 w-48 bg-white rounded-md shadow-lg py-1 z-50">
                            <a href="{{ route('profile.edit') }}" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">Profil</a>
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit" class="block w-full text-left px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">
                                    Déconnexion
                                </button>
                            </form>
                        </div>
                    </div>
                @else
                    <a href="{{ route('login') }}" class="btn-primary">Connexion</a>
                @endauth
            </div>

            <details class="lg:hidden relative">
                <summary class="list-none cursor-pointer rounded-md p-2 text-slate-700 hover:text-ceeac-blue focus-ring">
                    <span class="sr-only">Menu</span>
                    <svg class="h-6 w-6" viewBox="0 0 24 24" aria-hidden="true" fill="none" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16" />
                    </svg>
                </summary>
                <div class="absolute right-0 mt-2 w-72 rounded-lg border border-slate-200 bg-white shadow-lg p-4 space-y-3">
                    @foreach ($items as $item)
                        <a href="{{ route($item['route']) }}"
                            class="block text-sm {{ request()->routeIs($item['route']) ? 'text-ceeac-blue' : 'text-slate-700' }} hover:text-ceeac-blue">
                            {{ $item['label'] }}
                        </a>
                    @endforeach
                    <div class="pt-2 border-t border-slate-200 flex flex-col gap-2">
                        <x-language-switcher />
                        @auth
                            <a href="{{ route('profile.edit') }}" class="btn-secondary w-full text-center">Profil</a>
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit" class="btn-secondary w-full text-center">Déconnexion</button>
                            </form>
                        @else
                            <a href="{{ route('login') }}" class="btn-primary w-full text-center">Connexion</a>
                        @endauth
                    </div>
                </div>
            </details>
        </div>
    </div>
</header>
