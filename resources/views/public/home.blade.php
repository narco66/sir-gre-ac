@extends('layouts.portal')

@section('title', __('portal.home.title'))
@section('meta_description', __('portal.home.meta'))

@section('content')
    <section class="hero">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8 py-16 lg:py-24">
            <div class="grid gap-12 lg:grid-cols-2 lg:items-center">
                <div class="space-y-6">
                    <p class="badge-soft inline-flex">{{ __('portal.home.badge') }}</p>
                    <h1 class="text-4xl sm:text-5xl font-display text-slate-900">
                        {{ __('portal.home.heading') }}
                    </h1>
                    <p class="text-lg text-slate-700">
                        {{ __('portal.home.subheading') }}
                    </p>
                    <div class="flex flex-wrap gap-3">
                        <a href="{{ route('catalogue.index') }}" class="btn-primary">
                            {{ __('portal.home.cta_data') }}
                        </a>
                        <a href="{{ route('map.index') }}" class="btn-secondary">
                            {{ __('portal.home.cta_map') }}
                        </a>
                        @auth
                            <a href="{{ route('dashboard') }}" class="btn-secondary">
                                Espace admin
                            </a>
                        @else
                            <a href="{{ route('login') }}" class="btn-secondary">
                                Connexion admin
                            </a>
                        @endauth
                    </div>
                </div>
                <div class="card card-hero">
                    <p class="text-xs uppercase tracking-wide text-slate-500">{{ __('portal.home.hero_card.kicker') }}</p>
                    <h2 class="mt-3 text-2xl font-semibold text-slate-900">{{ __('portal.home.hero_card.title') }}</h2>
                    <p class="mt-3 text-sm text-slate-600">{{ __('portal.home.hero_card.summary') }}</p>
                    <div class="mt-6 grid grid-cols-2 gap-4 text-sm text-slate-600">
                        <div>
                            <p class="text-xs uppercase text-slate-400">{{ __('portal.home.hero_card.stat_1_label') }}</p>
                            <p class="text-lg font-semibold text-slate-900">92%</p>
                        </div>
                        <div>
                            <p class="text-xs uppercase text-slate-400">{{ __('portal.home.hero_card.stat_2_label') }}</p>
                            <p class="text-lg font-semibold text-slate-900">+48</p>
                        </div>
                        <div>
                            <p class="text-xs uppercase text-slate-400">{{ __('portal.home.hero_card.stat_3_label') }}</p>
                            <p class="text-lg font-semibold text-slate-900">18</p>
                        </div>
                        <div>
                            <p class="text-xs uppercase text-slate-400">{{ __('portal.home.hero_card.stat_4_label') }}</p>
                            <p class="text-lg font-semibold text-slate-900">6</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="section">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <x-section-title :title="__('portal.home.stats.title')" :subtitle="__('portal.home.stats.subtitle')" />
            <div class="mt-8 grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
                @foreach ($stats as $stat)
                    <x-stat-card :label="$stat['label']" :value="$stat['value']" :trend="$stat['trend']" />
                @endforeach
            </div>
        </div>
    </section>

    <section class="section bg-white">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <x-section-title :title="__('portal.home.modules.title')" :subtitle="__('portal.home.modules.subtitle')" />
            <div class="mt-8 grid gap-6 md:grid-cols-2 xl:grid-cols-3">
                @foreach ($modules as $module)
                    <x-module-card :title="$module['title']" :description="$module['description']" :route="$module['route']" />
                @endforeach
            </div>
        </div>
    </section>

    <section class="section">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="flex flex-col lg:flex-row lg:items-end lg:justify-between gap-6">
                <x-section-title :title="__('portal.home.updates.title')" :subtitle="__('portal.home.updates.subtitle')" />
                <a href="{{ route('catalogue.index') }}" class="btn-secondary">
                    {{ __('portal.home.updates.cta') }}
                </a>
            </div>
            <div class="mt-8 grid gap-4 lg:grid-cols-2">
                @foreach ($updates as $item)
                    <x-update-item :item="$item" />
                @endforeach
            </div>
        </div>
    </section>

    <section class="section bg-white">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <x-section-title :title="__('portal.home.compliance.title')" :subtitle="__('portal.home.compliance.subtitle')" />
            <div class="mt-6 flex flex-wrap gap-3">
                <span class="badge-cta">OGC</span>
                <span class="badge-cta">ISO 19115</span>
                <span class="badge-cta">GIRE</span>
                <span class="badge-cta">INSPIRE</span>
                <span class="badge-cta">Open Data Charter</span>
            </div>
            <div class="mt-8 grid gap-6 lg:grid-cols-2">
                <div class="card">
                    <h3 class="text-lg font-semibold text-slate-900">{{ __('portal.home.compliance.card_1_title') }}</h3>
                    <p class="mt-2 text-sm text-slate-600">{{ __('portal.home.compliance.card_1_body') }}</p>
                </div>
                <div class="card">
                    <h3 class="text-lg font-semibold text-slate-900">{{ __('portal.home.compliance.card_2_title') }}</h3>
                    <p class="mt-2 text-sm text-slate-600">{{ __('portal.home.compliance.card_2_body') }}</p>
                </div>
            </div>
        </div>
    </section>

    <section class="section">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <x-section-title :title="__('portal.home.partners.title')" :subtitle="__('portal.home.partners.subtitle')" />
            <div class="mt-8 grid gap-4 sm:grid-cols-2 lg:grid-cols-5">
                @foreach ($partners as $partner)
                    <div class="card card-flat flex items-center justify-center text-sm text-slate-600">
                        {{ $partner['name'] }}
                    </div>
                @endforeach
            </div>
            <div class="mt-10 card card-flat">
                <h3 class="text-lg font-semibold text-slate-900">{{ __('portal.home.members.title') }}</h3>
                <p class="mt-2 text-sm text-slate-600">{{ __('portal.home.members.subtitle') }}</p>
                <div class="mt-4 flex flex-wrap gap-2">
                    @foreach ($memberStates as $state)
                        <span class="badge-outline">{{ $state }}</span>
                    @endforeach
                </div>
            </div>
        </div>
    </section>
@endsection
