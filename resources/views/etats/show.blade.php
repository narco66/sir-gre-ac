@extends('layouts.portal')

@section('title', 'Etat membre - '.$country->name)
@section('meta_description', 'Cartes thematiques et donnees eau pour '.$country->name)

@push('styles')
<style>
    #country-map { height: 620px; width: 100%; border-radius: 0.75rem; }
</style>
@endpush

@section('content')
<section class="section">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8 space-y-6">
        <x-breadcrumb :items="[
            ['label' => __('portal.nav.home'), 'url' => route('home')],
            ['label' => 'Etats membres'],
            ['label' => $country->name],
        ]" />

        <div class="bg-white border border-slate-200 rounded-2xl p-6">
            <div class="flex flex-col md:flex-row md:items-start md:justify-between gap-5">
                <div>
                    <p class="text-sm text-slate-500">Etat membre CEEAC</p>
                    <h1 class="text-3xl font-display text-slate-900 mt-1">{{ $country->flag_emoji }} {{ $country->name }}</h1>
                    <p class="text-sm text-slate-600 mt-3">{{ $country->summary ?? 'Profil pays eau et environnement.' }}</p>

                    @auth
                        @can('sync.manage')
                            <div class="mt-4">
                                <a href="{{ route('admin.sync.country', ['country' => strtolower($country->code_iso2)]) }}" class="inline-flex items-center px-4 py-2 rounded-md bg-slate-800 text-white hover:bg-slate-700">
                                    Synchroniser (Admin)
                                </a>
                            </div>
                        @endcan
                    @endauth
                </div>
                <div class="grid grid-cols-2 gap-3 text-sm">
                    <div class="rounded-lg border border-slate-200 p-3">
                        <p class="text-slate-500">ISO2</p>
                        <p class="font-semibold text-slate-900">{{ $country->code_iso2 }}</p>
                    </div>
                    <div class="rounded-lg border border-slate-200 p-3">
                        <p class="text-slate-500">ISO3</p>
                        <p class="font-semibold text-slate-900">{{ $country->code_iso3 }}</p>
                    </div>
                    <div class="rounded-lg border border-slate-200 p-3 col-span-2">
                        <p class="text-slate-500">Capitale</p>
                        <p class="font-semibold text-slate-900">{{ $country->capital ?: '-' }}</p>
                    </div>
                </div>
            </div>
        </div>

        <div class="grid gap-6 lg:grid-cols-[1fr,360px]">
            <div class="bg-white border border-slate-200 rounded-2xl p-4">
                <div id="country-map"></div>
            </div>

            <div class="space-y-4">
                <div class="bg-white border border-slate-200 rounded-2xl p-4">
                    <h2 class="text-lg font-semibold text-slate-900 mb-3">Donnees du pays</h2>
                    <div class="grid grid-cols-2 gap-3 text-sm">
                        <div class="rounded-lg bg-slate-50 p-3"><p class="text-slate-500">Stations</p><p class="font-semibold">{{ number_format($stats['stations']) }}</p></div>
                        <div class="rounded-lg bg-slate-50 p-3"><p class="text-slate-500">Infrastructures</p><p class="font-semibold">{{ number_format($stats['infrastructures']) }}</p></div>
                        <div class="rounded-lg bg-slate-50 p-3"><p class="text-slate-500">Bassins</p><p class="font-semibold">{{ number_format($stats['basins']) }}</p></div>
                        <div class="rounded-lg bg-slate-50 p-3"><p class="text-slate-500">Admin units</p><p class="font-semibold">{{ number_format($stats['admin_units']) }}</p></div>
                    </div>
                    <div class="mt-3 rounded-lg border border-slate-200 p-3 text-sm">
                        <p class="text-slate-500">Couches disponibles</p>
                        <p class="font-semibold text-slate-900">{{ number_format($stats['map_layers']) }}</p>
                    </div>
                </div>

                <div class="bg-white border border-slate-200 rounded-2xl p-4">
                    <div class="flex items-center justify-between mb-3">
                        <h2 class="text-lg font-semibold text-slate-900">Cartes thematiques</h2>
                        <label class="inline-flex items-center gap-2 text-xs text-slate-600">
                            <input id="layers-with-data-only" type="checkbox" class="rounded border-slate-300 text-ceeac-blue focus:ring-ceeac-blue">
                            Avec donnees
                        </label>
                    </div>
                    <div id="country-layer-groups" class="space-y-4 max-h-[360px] overflow-auto pr-1">
                        <p class="text-sm text-slate-500">Chargement des couches...</p>
                    </div>
                </div>

                <div class="bg-white border border-slate-200 rounded-2xl p-4">
                    <h2 class="text-lg font-semibold text-slate-900 mb-3">Legendes</h2>
                    <div id="country-legends" class="space-y-2 max-h-[320px] overflow-auto pr-1"></div>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection

@push('scripts')
    <script>
        window.countryMapConfig = {
            baseUrl: @json($geoserverBaseUrl),
            bbox: @json($bbox),
            layersEndpoint: @json($layersEndpoint),
            layersHitsEndpoint: @json(route('states.layers.hits', ['slug' => $country->slug ?: \Illuminate\Support\Str::slug($country->name)])),
        };
    </script>
@endpush
