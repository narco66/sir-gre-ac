@extends('layouts.portal')

@section('title', __('portal.about.title'))
@section('meta_description', __('portal.about.meta'))

@section('content')
    <section class="section">
        <div class="mx-auto max-w-5xl px-4 sm:px-6 lg:px-8 space-y-8">
            <x-breadcrumb :items="[
                ['label' => __('portal.nav.home'), 'url' => route('home')],
                ['label' => __('portal.about.title')],
            ]" />

            <div class="space-y-4">
                <h1 class="text-3xl sm:text-4xl font-display text-slate-900">{{ __('portal.about.heading') }}</h1>
                <p class="text-base text-slate-700">{{ __('portal.about.lead') }}</p>
            </div>

            <div class="grid gap-6 md:grid-cols-3">
                <div class="card">
                    <h2 class="text-lg font-semibold text-slate-900">{{ __('portal.about.mission.title') }}</h2>
                    <p class="mt-2 text-sm text-slate-600">{{ __('portal.about.mission.body') }}</p>
                </div>
                <div class="card">
                    <h2 class="text-lg font-semibold text-slate-900">{{ __('portal.about.vision.title') }}</h2>
                    <p class="mt-2 text-sm text-slate-600">{{ __('portal.about.vision.body') }}</p>
                </div>
                <div class="card">
                    <h2 class="text-lg font-semibold text-slate-900">{{ __('portal.about.scope.title') }}</h2>
                    <p class="mt-2 text-sm text-slate-600">{{ __('portal.about.scope.body') }}</p>
                </div>
            </div>

            <div class="card card-flat">
                <h2 class="text-lg font-semibold text-slate-900">{{ __('portal.about.commitments.title') }}</h2>
                <ul class="mt-3 grid gap-3 sm:grid-cols-2 text-sm text-slate-600 list-disc list-inside">
                    <li>{{ __('portal.about.commitments.items.0') }}</li>
                    <li>{{ __('portal.about.commitments.items.1') }}</li>
                    <li>{{ __('portal.about.commitments.items.2') }}</li>
                    <li>{{ __('portal.about.commitments.items.3') }}</li>
                </ul>
            </div>
        </div>
    </section>
@endsection
