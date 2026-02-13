@extends('layouts.portal')

@section('title', $dataset['title'])
@section('meta_description', $dataset['summary'])

@section('content')
    <section class="section">
        <div class="mx-auto max-w-5xl px-4 sm:px-6 lg:px-8 space-y-8">
            <x-breadcrumb :items="[
                ['label' => __('portal.nav.home'), 'url' => route('home')],
                ['label' => __('portal.catalogue.title'), 'url' => route('catalogue.index')],
                ['label' => $dataset['title']],
            ]" />

            <div class="space-y-3">
                <span class="badge-soft">{{ $dataset['status'] }}</span>
                <h1 class="text-3xl sm:text-4xl font-display text-slate-900">{{ $dataset['title'] }}</h1>
                <p class="text-base text-slate-700">{{ $dataset['summary'] }}</p>
            </div>

            <div class="grid gap-6 lg:grid-cols-2">
                <div id="metadata" class="card">
                    <h2 class="text-lg font-semibold text-slate-900">{{ __('portal.catalogue.details.metadata') }}</h2>
                    <dl class="mt-4 space-y-2 text-sm text-slate-600">
                        <div class="flex justify-between gap-4">
                            <dt>{{ __('portal.catalogue.details.theme') }}</dt>
                            <dd class="font-medium text-slate-800">{{ $dataset['theme'] }}</dd>
                        </div>
                        <div class="flex justify-between gap-4">
                            <dt>{{ __('portal.catalogue.details.license') }}</dt>
                            <dd class="font-medium text-slate-800">{{ $dataset['license'] }}</dd>
                        </div>
                        <div class="flex justify-between gap-4">
                            <dt>{{ __('portal.catalogue.details.coverage') }}</dt>
                            <dd class="font-medium text-slate-800">{{ $dataset['coverage'] }}</dd>
                        </div>
                        <div class="flex justify-between gap-4">
                            <dt>{{ __('portal.catalogue.details.updated') }}</dt>
                            <dd class="font-medium text-slate-800">{{ $dataset['updated_at'] }}</dd>
                        </div>
                        <div class="flex justify-between gap-4">
                            <dt>{{ __('portal.catalogue.details.owner') }}</dt>
                            <dd class="font-medium text-slate-800">{{ $dataset['owner'] }}</dd>
                        </div>
                    </dl>
                </div>
                <div class="card">
                    <h2 class="text-lg font-semibold text-slate-900">{{ __('portal.catalogue.details.formats') }}</h2>
                    <div class="mt-3 flex flex-wrap gap-2">
                        @foreach ($dataset['formats'] as $format)
                            <span class="badge-outline">{{ $format }}</span>
                        @endforeach
                    </div>
                    <div class="mt-6 space-y-3 text-sm text-slate-600">
                        <p>{{ __('portal.catalogue.details.access') }}</p>
                        <div class="flex flex-wrap gap-3">
                            <button class="btn-primary" type="button">{{ __('portal.catalogue.details.cta_download') }}</button>
                            <a class="btn-secondary" href="#metadata">{{ __('portal.catalogue.details.cta_metadata') }}</a>
                        </div>
                    </div>
                </div>
            </div>

            <div class="card card-flat">
                <h2 class="text-lg font-semibold text-slate-900">{{ __('portal.catalogue.details.quality') }}</h2>
                <p class="mt-2 text-sm text-slate-600">{{ __('portal.catalogue.details.quality_body') }}</p>
                <div class="mt-4 flex flex-wrap gap-2">
                    <span class="badge-soft">Validation: 92%</span>
                    <span class="badge-soft">Metadata: 88%</span>
                    <span class="badge-soft">Actualite: 2026</span>
                </div>
            </div>
        </div>
    </section>
@endsection
