@extends('layouts.portal')

@section('title', __('portal.documentation.title'))
@section('meta_description', __('portal.documentation.meta'))

@section('content')
    <section class="section">
        <div class="mx-auto max-w-5xl px-4 sm:px-6 lg:px-8 space-y-8">
            <x-breadcrumb :items="[
                ['label' => __('portal.nav.home'), 'url' => route('home')],
                ['label' => __('portal.documentation.title')],
            ]" />

            <div class="space-y-3">
                <h1 class="text-3xl sm:text-4xl font-display text-slate-900">{{ __('portal.documentation.heading') }}</h1>
                <p class="text-base text-slate-700">{{ __('portal.documentation.lead') }}</p>
            </div>

            <div class="grid gap-6 md:grid-cols-2">
                <div class="card">
                    <h2 class="text-lg font-semibold text-slate-900">{{ __('portal.documentation.guides.title') }}</h2>
                    <ul class="mt-3 space-y-2 text-sm text-slate-600 list-disc list-inside">
                        <li>{{ __('portal.documentation.guides.items.0') }}</li>
                        <li>{{ __('portal.documentation.guides.items.1') }}</li>
                        <li>{{ __('portal.documentation.guides.items.2') }}</li>
                        <li>{{ __('portal.documentation.guides.items.3') }}</li>
                    </ul>
                    <div class="mt-4 grid gap-3">
                        @foreach ($guides as $guide)
                            <a href="{{ route('documentation.show', $guide['slug']) }}" class="card card-flat card-hover">
                                <p class="text-sm font-semibold text-slate-900">{{ $guide['title'] }}</p>
                                <p class="mt-1 text-xs text-slate-600">{{ $guide['intro'] }}</p>
                            </a>
                        @endforeach
                    </div>
                </div>
                <div class="card">
                    <h2 class="text-lg font-semibold text-slate-900">{{ __('portal.documentation.faq.title') }}</h2>
                    <div class="mt-3 space-y-3 text-sm text-slate-600">
                        <p><strong>{{ __('portal.documentation.faq.q1') }}</strong><br>{{ __('portal.documentation.faq.a1') }}</p>
                        <p><strong>{{ __('portal.documentation.faq.q2') }}</strong><br>{{ __('portal.documentation.faq.a2') }}</p>
                    </div>
                </div>
            </div>

            <div class="card card-flat">
                <h2 class="text-lg font-semibold text-slate-900">{{ __('portal.documentation.state.title') }}</h2>
                <p class="mt-2 text-sm text-slate-600">{{ __('portal.documentation.state.body') }}</p>
            </div>
        </div>
    </section>
@endsection
