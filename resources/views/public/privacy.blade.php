@extends('layouts.portal')

@section('title', __('portal.privacy.title'))
@section('meta_description', __('portal.privacy.meta'))

@section('content')
    <section class="section">
        <div class="mx-auto max-w-4xl px-4 sm:px-6 lg:px-8 space-y-8">
            <x-breadcrumb :items="[
                ['label' => __('portal.nav.home'), 'url' => route('home')],
                ['label' => __('portal.privacy.title')],
            ]" />

            <div class="space-y-3">
                <h1 class="text-3xl sm:text-4xl font-display text-slate-900">{{ __('portal.privacy.heading') }}</h1>
                <p class="text-base text-slate-700">{{ __('portal.privacy.lead') }}</p>
            </div>

            <div class="card">
                <h2 class="text-lg font-semibold text-slate-900">{{ __('portal.privacy.data.title') }}</h2>
                <p class="mt-2 text-sm text-slate-600">{{ __('portal.privacy.data.body') }}</p>
            </div>
            <div class="card">
                <h2 class="text-lg font-semibold text-slate-900">{{ __('portal.privacy.rights.title') }}</h2>
                <p class="mt-2 text-sm text-slate-600">{{ __('portal.privacy.rights.body') }}</p>
            </div>
            <div class="card card-flat">
                <h2 class="text-lg font-semibold text-slate-900">{{ __('portal.privacy.cookies.title') }}</h2>
                <p class="mt-2 text-sm text-slate-600">{{ __('portal.privacy.cookies.body') }}</p>
            </div>
        </div>
    </section>
@endsection
