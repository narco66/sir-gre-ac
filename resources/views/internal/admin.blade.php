@extends('layouts.admin')

@section('title', __('portal.internal.admin.title'))
@section('header', __('portal.internal.admin.heading'))

@section('content')
        <div class="max-w-6xl space-y-8">
            <div class="space-y-2">
                <p class="text-sm text-slate-600">{{ __('portal.internal.admin.lead') }}</p>
            </div>

            <div class="grid gap-6 md:grid-cols-2 xl:grid-cols-3">
                <a href="{{ route('admin.datasets.index') }}" class="card card-hover">
                    <h2 class="text-lg font-semibold text-slate-900">{{ __('portal.internal.admin.cards.datasets') }}</h2>
                    <p class="mt-2 text-sm text-slate-600">{{ __('portal.internal.admin.cards.datasets_body') }}</p>
                </a>
                <a href="{{ route('admin.stations.index') }}" class="card card-hover">
                    <h2 class="text-lg font-semibold text-slate-900">{{ __('portal.internal.admin.cards.stations') }}</h2>
                    <p class="mt-2 text-sm text-slate-600">{{ __('portal.internal.admin.cards.stations_body') }}</p>
                </a>
                <a href="{{ route('admin.imports.index') }}" class="card card-hover">
                    <h2 class="text-lg font-semibold text-slate-900">{{ __('portal.internal.admin.cards.imports') }}</h2>
                    <p class="mt-2 text-sm text-slate-600">{{ __('portal.internal.admin.cards.imports_body') }}</p>
                </a>
                <a href="{{ route('admin.gis-layers.index') }}" class="card card-hover">
                    <h2 class="text-lg font-semibold text-slate-900">{{ __('portal.internal.admin.cards.gis') }}</h2>
                    <p class="mt-2 text-sm text-slate-600">{{ __('portal.internal.admin.cards.gis_body') }}</p>
                </a>
                <a href="{{ route('admin.audit.index') }}" class="card card-hover">
                    <h2 class="text-lg font-semibold text-slate-900">{{ __('portal.internal.admin.cards.audit') }}</h2>
                    <p class="mt-2 text-sm text-slate-600">{{ __('portal.internal.admin.cards.audit_body') }}</p>
                </a>
                <a href="{{ route('admin.settings.users.index') }}" class="card card-hover">
                    <h2 class="text-lg font-semibold text-slate-900">{{ __('portal.internal.admin.cards.users') }}</h2>
                    <p class="mt-2 text-sm text-slate-600">{{ __('portal.internal.admin.cards.users_body') }}</p>
                </a>
            </div>
        </div>
@endsection
