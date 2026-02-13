@extends('layouts.portal')

@section('title', __('portal.api.title'))
@section('meta_description', __('portal.api.meta'))

@section('content')
    <section class="section">
        <div class="mx-auto max-w-5xl px-4 sm:px-6 lg:px-8 space-y-8">
            <x-breadcrumb :items="[
                ['label' => __('portal.nav.home'), 'url' => route('home')],
                ['label' => __('portal.api.title')],
            ]" />

            <div class="space-y-3">
                <h1 class="text-3xl sm:text-4xl font-display text-slate-900">{{ __('portal.api.heading') }}</h1>
                <p class="text-base text-slate-700">{{ __('portal.api.lead') }}</p>
            </div>

            <div class="card">
                <h2 class="text-lg font-semibold text-slate-900">{{ __('portal.api.access.title') }}</h2>
                <p class="mt-2 text-sm text-slate-600">{{ __('portal.api.access.body') }}</p>
                <div class="mt-4 flex flex-wrap gap-3">
                    <button class="btn-primary" type="button">{{ __('portal.api.access.cta_key') }}</button>
                    <a href="{{ route('documentation.index') }}" class="btn-secondary">{{ __('portal.api.access.cta_doc') }}</a>
                </div>
            </div>

            <div class="grid gap-6 md:grid-cols-2">
                <div class="card card-flat">
                    <h3 class="text-lg font-semibold text-slate-900">{{ __('portal.api.endpoints.title') }}</h3>
                    <ul class="mt-3 space-y-2 text-sm text-slate-600">
                        <li><span class="badge-outline">GET</span> /api/v1/datasets</li>
                        <li><span class="badge-outline">GET</span> /api/v1/datasets/{id}</li>
                        <li><span class="badge-outline">GET</span> /api/v1/stations</li>
                        <li><span class="badge-outline">GET</span> /api/v1/indicators</li>
                    </ul>
                </div>
                <div class="card card-flat">
                    <h3 class="text-lg font-semibold text-slate-900">{{ __('portal.api.sla.title') }}</h3>
                    <p class="mt-2 text-sm text-slate-600">{{ __('portal.api.sla.body') }}</p>
                    <div class="mt-3 flex flex-wrap gap-2">
                        <span class="badge-soft">99.5% uptime</span>
                        <span class="badge-soft">Throttling</span>
                        <span class="badge-soft">OAuth2</span>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
