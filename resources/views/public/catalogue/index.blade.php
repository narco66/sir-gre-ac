@extends('layouts.portal')

@section('title', __('portal.catalogue.title'))
@section('meta_description', __('portal.catalogue.meta'))

@section('content')
    <section class="section">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8 space-y-8">
            <x-breadcrumb :items="[
                ['label' => __('portal.nav.home'), 'url' => route('home')],
                ['label' => __('portal.catalogue.title')],
            ]" />

            <div class="flex flex-col lg:flex-row lg:items-end lg:justify-between gap-6">
                <div class="space-y-2">
                    <h1 class="text-3xl sm:text-4xl font-display text-slate-900">{{ __('portal.catalogue.heading') }}</h1>
                    <p class="text-base text-slate-700">{{ __('portal.catalogue.lead') }}</p>
                </div>
                <form method="GET" class="card card-flat flex flex-wrap gap-3 items-end">
                    <div class="min-w-[180px]">
                        <label class="text-xs text-slate-500">{{ __('portal.catalogue.filters.search') }}</label>
                        <input type="text" name="q" value="{{ $query }}" class="input" placeholder="{{ __('portal.catalogue.filters.placeholder') }}">
                    </div>
                    <div class="min-w-[180px]">
                        <label class="text-xs text-slate-500">{{ __('portal.catalogue.filters.theme') }}</label>
                        <select name="theme" class="input">
                            <option value="">{{ __('portal.catalogue.filters.all') }}</option>
                            @foreach ($themes as $option)
                                <option value="{{ $option }}" @selected($theme === $option)>{{ $option }}</option>
                            @endforeach
                        </select>
                    </div>
                    <button type="submit" class="btn-primary">{{ __('portal.catalogue.filters.apply') }}</button>
                </form>
            </div>

            <div class="grid gap-6 md:grid-cols-2 xl:grid-cols-3">
                @forelse ($datasets as $dataset)
                    <x-dataset-card :dataset="$dataset" />
                @empty
                    <div class="card card-flat md:col-span-2 xl:col-span-3 text-center text-slate-600">
                        <p class="text-sm">{{ __('portal.catalogue.empty') }}</p>
                    </div>
                @endforelse
            </div>

            <div class="card card-flat">
                <h2 class="text-lg font-semibold text-slate-900">{{ __('portal.catalogue.state.title') }}</h2>
                <p class="mt-2 text-sm text-slate-600">{{ __('portal.catalogue.state.body') }}</p>
            </div>
        </div>
    </section>
@endsection
