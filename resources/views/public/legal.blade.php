@extends('layouts.portal')

@section('title', __('portal.legal.title'))
@section('meta_description', __('portal.legal.meta'))

@section('content')
    <section class="section">
        <div class="mx-auto max-w-4xl px-4 sm:px-6 lg:px-8 space-y-8">
            <x-breadcrumb :items="[
                ['label' => __('portal.nav.home'), 'url' => route('home')],
                ['label' => __('portal.legal.title')],
            ]" />

            <div class="space-y-3">
                <h1 class="text-3xl sm:text-4xl font-display text-slate-900">{{ __('portal.legal.heading') }}</h1>
                <p class="text-base text-slate-700">{{ __('portal.legal.lead') }}</p>
            </div>

            <div class="card">
                <h2 class="text-lg font-semibold text-slate-900">{{ __('portal.legal.publisher.title') }}</h2>
                <p class="mt-2 text-sm text-slate-600">{{ __('portal.legal.publisher.body') }}</p>
            </div>
            <div class="card">
                <h2 class="text-lg font-semibold text-slate-900">{{ __('portal.legal.hosting.title') }}</h2>
                <p class="mt-2 text-sm text-slate-600">{{ __('portal.legal.hosting.body') }}</p>
            </div>
            <div class="card card-flat">
                <h2 class="text-lg font-semibold text-slate-900">{{ __('portal.legal.ip.title') }}</h2>
                <p class="mt-2 text-sm text-slate-600">{{ __('portal.legal.ip.body') }}</p>
            </div>
        </div>
    </section>
@endsection
