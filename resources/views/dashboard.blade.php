<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <div>
                <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                    Espace interne
                </h2>
                <p class="text-sm text-gray-500 mt-1">Accès rapide aux modules internes et au suivi des actions.</p>
            </div>
            <a href="{{ route('admin.dashboard') }}" class="inline-flex items-center px-4 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700 transition">
                Aller au back-office
            </a>
        </div>
    </x-slot>

    @php
        $quickLinks = [
            ['label' => 'Datasets', 'route' => 'admin.datasets.index', 'desc' => 'Gouvernance des jeux de données'],
            ['label' => 'Stations', 'route' => 'admin.stations.index', 'desc' => 'Réseau d’observation'],
            ['label' => 'Mesures', 'route' => 'admin.measurements.index', 'desc' => 'Séries et validations'],
            ['label' => 'Imports', 'route' => 'admin.imports.index', 'desc' => 'Suivi des lots ETL'],
            ['label' => 'Qualité', 'route' => 'admin.referentiels.quality-rules', 'desc' => 'Règles et contrôles'],
            ['label' => 'Journal d’audit', 'route' => 'admin.audit.index', 'desc' => 'Traçabilité'],
        ];

        $requests = [
            ['title' => 'Validation jeu de données DS-014', 'status' => 'En revue', 'owner' => 'Cellule Données', 'due' => 'Aujourd’hui'],
            ['title' => 'Relecture import hydrométrie', 'status' => 'À traiter', 'owner' => 'Qualité', 'due' => '2 jours'],
            ['title' => 'Publication indicateurs Q1', 'status' => 'En attente', 'owner' => 'SIG', 'due' => 'Cette semaine'],
            ['title' => 'Retour partenaire: Congo', 'status' => 'Réponse requise', 'owner' => 'Gouvernance', 'due' => '5 jours'],
        ];

        $validations = [
            ['item' => 'DS-008 – Stations 2024', 'state' => 'Validé', 'actor' => 'A. Mvondo', 'date' => '31/01/2026'],
            ['item' => 'DS-011 – Qualité eau', 'state' => 'En revue', 'actor' => 'C. Nguema', 'date' => '01/02/2026'],
            ['item' => 'DS-002 – Pluviométrie', 'state' => 'Rejeté', 'actor' => 'R. Ndzi', 'date' => '29/01/2026'],
        ];
    @endphp

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-8">
            <div class="grid gap-6 md:grid-cols-2 xl:grid-cols-3">
                @foreach($quickLinks as $link)
                    <a href="{{ route($link['route']) }}" class="bg-white shadow-sm rounded-lg p-5 border border-gray-100 hover:border-blue-200 hover:shadow transition">
                        <h3 class="text-lg font-semibold text-gray-900">{{ $link['label'] }}</h3>
                        <p class="text-sm text-gray-500 mt-2">{{ $link['desc'] }}</p>
                    </a>
                @endforeach
            </div>

            <div class="grid gap-6 lg:grid-cols-3">
                <div class="lg:col-span-2 bg-white shadow-sm rounded-lg p-6 border border-gray-100">
                    <div class="flex items-center justify-between">
                        <h3 class="text-lg font-semibold text-gray-900">Suivi des demandes</h3>
                        <span class="text-xs text-gray-400">Dernière mise à jour: aujourd’hui</span>
                    </div>
                    <div class="mt-4 divide-y divide-gray-100">
                        @foreach($requests as $request)
                            <div class="py-3 flex items-start justify-between">
                                <div>
                                    <p class="text-sm font-medium text-gray-900">{{ $request['title'] }}</p>
                                    <p class="text-xs text-gray-500 mt-1">{{ $request['owner'] }} • Échéance: {{ $request['due'] }}</p>
                                </div>
                                <span class="text-xs font-semibold px-2 py-1 rounded-full bg-blue-50 text-blue-700">{{ $request['status'] }}</span>
                            </div>
                        @endforeach
                    </div>
                </div>

                <div class="bg-white shadow-sm rounded-lg p-6 border border-gray-100">
                    <h3 class="text-lg font-semibold text-gray-900">Tableau des validations</h3>
                    <p class="text-sm text-gray-500 mt-1">Retours partenaires et validation interne.</p>
                    <div class="mt-4 space-y-3">
                        @foreach($validations as $validation)
                            <div class="border border-gray-100 rounded-lg p-3">
                                <p class="text-sm font-medium text-gray-900">{{ $validation['item'] }}</p>
                                <p class="text-xs text-gray-500 mt-1">{{ $validation['actor'] }} • {{ $validation['date'] }}</p>
                                <span class="inline-flex mt-2 text-xs font-semibold px-2 py-1 rounded-full {{ $validation['state'] === 'Validé' ? 'bg-green-50 text-green-700' : ($validation['state'] === 'Rejeté' ? 'bg-red-50 text-red-700' : 'bg-amber-50 text-amber-700') }}">
                                    {{ $validation['state'] }}
                                </span>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
