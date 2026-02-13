@extends('layouts.portal')

@section('title', __('portal.accessibility.title'))
@section('meta_description', __('portal.accessibility.meta'))

@section('content')
    <section class="section">
        <div class="mx-auto max-w-4xl px-4 sm:px-6 lg:px-8 space-y-8">
            <x-breadcrumb :items="[
                ['label' => __('portal.nav.home'), 'url' => route('home')],
                ['label' => __('portal.accessibility.title')],
            ]" />

            <div class="space-y-3">
                <h1 class="text-3xl sm:text-4xl font-display text-slate-900">{{ __('portal.accessibility.heading') }}</h1>
                <p class="text-base text-slate-700">{{ __('portal.accessibility.lead') }}</p>
            </div>

            <div class="card">
                <h2 class="text-lg font-semibold text-slate-900">{{ __('portal.accessibility.commitment.title') }}</h2>
                <p class="mt-2 text-sm text-slate-600">{{ __('portal.accessibility.commitment.body') }}</p>
            </div>
            <div class="card">
                <h2 class="text-lg font-semibold text-slate-900">{{ __('portal.accessibility.audit.title') }}</h2>
                <p class="mt-2 text-sm text-slate-600">{{ __('portal.accessibility.audit.body') }}</p>
            </div>
            <div class="card card-flat">
                <h2 class="text-lg font-semibold text-slate-900">{{ __('portal.accessibility.contact.title') }}</h2>
                <p class="mt-2 text-sm text-slate-600">{{ __('portal.accessibility.contact.body') }}</p>
            </div>
        </div>
    </section>
@endsection
