@extends('layouts.portal')

@section('title', 'Etats membres')
@section('meta_description', 'Liste des Etats membres CEEAC et acces aux cartes thematiques pays.')

@section('content')
<section class="section-padding">
    <div class="container-shell space-y-8">
        <div>
            <h1 class="text-3xl font-bold text-slate-900">Etats membres</h1>
            <p class="mt-2 text-slate-600">Accedez aux pages pays et cartes thematiques GeoServer.</p>
        </div>

        @if ($countries->isEmpty())
            <div class="card-panel">
                <p class="text-sm text-slate-600">Aucun Etat membre actif n'est configure.</p>
            </div>
        @else
            <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
                @foreach ($countries as $country)
                    @php
                        $slug = $country->slug ?: \Illuminate\Support\Str::slug($country->name);
                    @endphp
                    <a href="{{ route('states.show', ['slug' => $slug]) }}" class="card-panel hover:border-ceeac-blue transition block">
                        <div class="flex items-start justify-between gap-4">
                            <div>
                                <h2 class="text-lg font-semibold text-slate-900">{{ $country->name }}</h2>
                                <p class="text-sm text-slate-500 mt-1">
                                    {{ $country->code_iso3 ?: $country->code_iso2 ?: 'N/A' }}
                                    @if ($country->capital)
                                        - Capitale: {{ $country->capital }}
                                    @endif
                                </p>
                            </div>
                            <span class="badge-soft">Voir</span>
                        </div>
                    </a>
                @endforeach
            </div>
        @endif
    </div>
</section>
@endsection
