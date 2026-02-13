@extends('layouts.portal')

@section('title', 'Gouvernance - SIR-GRE-AC')
@section('meta_description', 'Cadre institutionnel, rôles, processus de validation et politiques de gouvernance des données du SIR-GRE-AC.')

@push('styles')
<style>
    .workflow-step { position: relative; }
    .workflow-step:not(:last-child)::after {
        content: '';
        position: absolute;
        top: 50%;
        right: -1.5rem;
        width: 1.5rem;
        height: 2px;
        background: #cbd5e1;
    }
    @media (max-width: 768px) {
        .workflow-step:not(:last-child)::after {
            display: none;
        }
    }
</style>
@endpush

@section('content')
<section class="section bg-gradient-to-b from-slate-50 to-white">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8 space-y-12">

        <!-- Breadcrumb -->
        <x-breadcrumb :items="[
            ['label' => 'Accueil', 'url' => route('home')],
            ['label' => 'Gouvernance'],
        ]" />

        <!-- Hero Section -->
        <div class="text-center max-w-3xl mx-auto space-y-4">
            <span class="inline-block px-3 py-1 text-xs font-semibold text-blue-700 bg-blue-100 rounded-full">Cadre institutionnel</span>
            <h1 class="text-3xl sm:text-4xl lg:text-5xl font-display text-slate-900">Gouvernance des données</h1>
            <p class="text-lg text-slate-600">Un modèle de gouvernance transparent pour assurer la qualité, la sécurité et l'interopérabilité des données hydriques en Afrique centrale.</p>
        </div>

        <!-- Quick Stats -->
        <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
            <div class="bg-white rounded-xl shadow-sm border border-slate-200 p-4 text-center">
                <div class="text-3xl font-bold text-blue-600">11</div>
                <div class="text-sm text-slate-600">États membres</div>
            </div>
            <div class="bg-white rounded-xl shadow-sm border border-slate-200 p-4 text-center">
                <div class="text-3xl font-bold text-green-600">6</div>
                <div class="text-sm text-slate-600">Rôles définis</div>
            </div>
            <div class="bg-white rounded-xl shadow-sm border border-slate-200 p-4 text-center">
                <div class="text-3xl font-bold text-amber-600">4</div>
                <div class="text-sm text-slate-600">Niveaux d'accès</div>
            </div>
            <div class="bg-white rounded-xl shadow-sm border border-slate-200 p-4 text-center">
                <div class="text-3xl font-bold text-purple-600">7</div>
                <div class="text-sm text-slate-600">États workflow</div>
            </div>
        </div>

        <!-- Navigation rapide -->
        <div class="flex flex-wrap justify-center gap-2">
            <a href="#structure" class="px-4 py-2 text-sm font-medium text-slate-700 bg-white border border-slate-300 rounded-lg hover:bg-slate-50 transition">Structure</a>
            <a href="#roles" class="px-4 py-2 text-sm font-medium text-slate-700 bg-white border border-slate-300 rounded-lg hover:bg-slate-50 transition">Rôles</a>
            <a href="#workflow" class="px-4 py-2 text-sm font-medium text-slate-700 bg-white border border-slate-300 rounded-lg hover:bg-slate-50 transition">Workflow</a>
            <a href="#classification" class="px-4 py-2 text-sm font-medium text-slate-700 bg-white border border-slate-300 rounded-lg hover:bg-slate-50 transition">Classification</a>
            <a href="#qualite" class="px-4 py-2 text-sm font-medium text-slate-700 bg-white border border-slate-300 rounded-lg hover:bg-slate-50 transition">Qualité</a>
            <a href="#partenaires" class="px-4 py-2 text-sm font-medium text-slate-700 bg-white border border-slate-300 rounded-lg hover:bg-slate-50 transition">Partenaires</a>
        </div>
    </div>
</section>

<!-- Structure Organisationnelle -->
<section id="structure" class="section bg-white">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8 space-y-8">
        <div class="text-center max-w-2xl mx-auto">
            <h2 class="text-2xl sm:text-3xl font-display text-slate-900">Structure organisationnelle</h2>
            <p class="mt-2 text-slate-600">Le SIR-GRE-AC s'inscrit dans le cadre institutionnel de la CEEAC pour la gestion intégrée des ressources en eau.</p>
        </div>

        <div class="grid md:grid-cols-3 gap-6">
            <!-- Niveau stratégique -->
            <div class="bg-gradient-to-br from-blue-50 to-blue-100 rounded-xl p-6 border border-blue-200">
                <div class="flex items-center gap-3 mb-4">
                    <div class="w-12 h-12 bg-blue-600 rounded-lg flex items-center justify-center">
                        <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path>
                        </svg>
                    </div>
                    <h3 class="text-lg font-semibold text-blue-900">Niveau stratégique</h3>
                </div>
                <ul class="space-y-2 text-sm text-blue-800">
                    <li class="flex items-start gap-2">
                        <svg class="w-4 h-4 mt-0.5 text-blue-600" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"></path></svg>
                        Conseil des Ministres CEEAC
                    </li>
                    <li class="flex items-start gap-2">
                        <svg class="w-4 h-4 mt-0.5 text-blue-600" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"></path></svg>
                        Commission de la CEEAC
                    </li>
                    <li class="flex items-start gap-2">
                        <svg class="w-4 h-4 mt-0.5 text-blue-600" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"></path></svg>
                        Comité de pilotage régional
                    </li>
                </ul>
            </div>

            <!-- Niveau opérationnel -->
            <div class="bg-gradient-to-br from-green-50 to-green-100 rounded-xl p-6 border border-green-200">
                <div class="flex items-center gap-3 mb-4">
                    <div class="w-12 h-12 bg-green-600 rounded-lg flex items-center justify-center">
                        <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path>
                        </svg>
                    </div>
                    <h3 class="text-lg font-semibold text-green-900">Niveau opérationnel</h3>
                </div>
                <ul class="space-y-2 text-sm text-green-800">
                    <li class="flex items-start gap-2">
                        <svg class="w-4 h-4 mt-0.5 text-green-600" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"></path></svg>
                        Unité technique SIR-GRE-AC
                    </li>
                    <li class="flex items-start gap-2">
                        <svg class="w-4 h-4 mt-0.5 text-green-600" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"></path></svg>
                        Points focaux nationaux
                    </li>
                    <li class="flex items-start gap-2">
                        <svg class="w-4 h-4 mt-0.5 text-green-600" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"></path></svg>
                        Organismes de bassin
                    </li>
                </ul>
            </div>

            <!-- Niveau technique -->
            <div class="bg-gradient-to-br from-purple-50 to-purple-100 rounded-xl p-6 border border-purple-200">
                <div class="flex items-center gap-3 mb-4">
                    <div class="w-12 h-12 bg-purple-600 rounded-lg flex items-center justify-center">
                        <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"></path>
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                        </svg>
                    </div>
                    <h3 class="text-lg font-semibold text-purple-900">Niveau technique</h3>
                </div>
                <ul class="space-y-2 text-sm text-purple-800">
                    <li class="flex items-start gap-2">
                        <svg class="w-4 h-4 mt-0.5 text-purple-600" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"></path></svg>
                        Administrateurs système
                    </li>
                    <li class="flex items-start gap-2">
                        <svg class="w-4 h-4 mt-0.5 text-purple-600" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"></path></svg>
                        Équipe SIG / GeoServer
                    </li>
                    <li class="flex items-start gap-2">
                        <svg class="w-4 h-4 mt-0.5 text-purple-600" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"></path></svg>
                        Support et maintenance
                    </li>
                </ul>
            </div>
        </div>
    </div>
</section>

<!-- Rôles et Responsabilités -->
<section id="roles" class="section bg-slate-50">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8 space-y-8">
        <div class="text-center max-w-2xl mx-auto">
            <h2 class="text-2xl sm:text-3xl font-display text-slate-900">Rôles et responsabilités</h2>
            <p class="mt-2 text-slate-600">Chaque utilisateur dispose de droits spécifiques selon son rôle dans le système.</p>
        </div>

        <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-6">
            <!-- Admin Technique -->
            <div class="bg-white rounded-xl shadow-sm border border-slate-200 p-6 hover:shadow-md transition">
                <div class="flex items-center gap-3 mb-4">
                    <div class="w-10 h-10 bg-red-100 rounded-lg flex items-center justify-center">
                        <svg class="w-5 h-5 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6V4m0 2a2 2 0 100 4m0-4a2 2 0 110 4m-6 8a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4m6 6v10m6-2a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4"></path>
                        </svg>
                    </div>
                    <div>
                        <h3 class="font-semibold text-slate-900">Administrateur technique</h3>
                        <span class="text-xs text-red-600 font-medium">Accès complet</span>
                    </div>
                </div>
                <ul class="space-y-2 text-sm text-slate-600">
                    <li>• Configuration système et sécurité</li>
                    <li>• Gestion des utilisateurs et rôles</li>
                    <li>• Synchronisation GeoServer</li>
                    <li>• Audit et journalisation</li>
                    <li>• Sauvegarde et restauration</li>
                </ul>
            </div>

            <!-- Admin Fonctionnel -->
            <div class="bg-white rounded-xl shadow-sm border border-slate-200 p-6 hover:shadow-md transition">
                <div class="flex items-center gap-3 mb-4">
                    <div class="w-10 h-10 bg-orange-100 rounded-lg flex items-center justify-center">
                        <svg class="w-5 h-5 text-orange-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"></path>
                        </svg>
                    </div>
                    <div>
                        <h3 class="font-semibold text-slate-900">Administrateur fonctionnel</h3>
                        <span class="text-xs text-orange-600 font-medium">Validation métier</span>
                    </div>
                </div>
                <ul class="space-y-2 text-sm text-slate-600">
                    <li>• Validation des datasets</li>
                    <li>• Gestion des institutions</li>
                    <li>• Définition des règles qualité</li>
                    <li>• Publication des données</li>
                    <li>• Gestion des référentiels</li>
                </ul>
            </div>

            <!-- Validateur -->
            <div class="bg-white rounded-xl shadow-sm border border-slate-200 p-6 hover:shadow-md transition">
                <div class="flex items-center gap-3 mb-4">
                    <div class="w-10 h-10 bg-blue-100 rounded-lg flex items-center justify-center">
                        <svg class="w-5 h-5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                    </div>
                    <div>
                        <h3 class="font-semibold text-slate-900">Validateur</h3>
                        <span class="text-xs text-blue-600 font-medium">Contrôle qualité</span>
                    </div>
                </div>
                <ul class="space-y-2 text-sm text-slate-600">
                    <li>• Revue des soumissions</li>
                    <li>• Contrôle de cohérence</li>
                    <li>• Validation ou rejet</li>
                    <li>• Commentaires de révision</li>
                    <li>• Suivi des workflows</li>
                </ul>
            </div>

            <!-- Contributeur -->
            <div class="bg-white rounded-xl shadow-sm border border-slate-200 p-6 hover:shadow-md transition">
                <div class="flex items-center gap-3 mb-4">
                    <div class="w-10 h-10 bg-green-100 rounded-lg flex items-center justify-center">
                        <svg class="w-5 h-5 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
                        </svg>
                    </div>
                    <div>
                        <h3 class="font-semibold text-slate-900">Contributeur</h3>
                        <span class="text-xs text-green-600 font-medium">Production</span>
                    </div>
                </div>
                <ul class="space-y-2 text-sm text-slate-600">
                    <li>• Création de datasets</li>
                    <li>• Import de mesures</li>
                    <li>• Documentation métadonnées</li>
                    <li>• Soumission pour validation</li>
                    <li>• Correction après rejet</li>
                </ul>
            </div>

            <!-- Observateur -->
            <div class="bg-white rounded-xl shadow-sm border border-slate-200 p-6 hover:shadow-md transition">
                <div class="flex items-center gap-3 mb-4">
                    <div class="w-10 h-10 bg-purple-100 rounded-lg flex items-center justify-center">
                        <svg class="w-5 h-5 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path>
                        </svg>
                    </div>
                    <div>
                        <h3 class="font-semibold text-slate-900">Observateur</h3>
                        <span class="text-xs text-purple-600 font-medium">Consultation</span>
                    </div>
                </div>
                <ul class="space-y-2 text-sm text-slate-600">
                    <li>• Consultation des données</li>
                    <li>• Accès aux rapports</li>
                    <li>• Visualisation cartographique</li>
                    <li>• Export des données publiques</li>
                    <li>• Feedback et commentaires</li>
                </ul>
            </div>

            <!-- Public -->
            <div class="bg-white rounded-xl shadow-sm border border-slate-200 p-6 hover:shadow-md transition">
                <div class="flex items-center gap-3 mb-4">
                    <div class="w-10 h-10 bg-slate-100 rounded-lg flex items-center justify-center">
                        <svg class="w-5 h-5 text-slate-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3.055 11H5a2 2 0 012 2v1a2 2 0 002 2 2 2 0 012 2v2.945M8 3.935V5.5A2.5 2.5 0 0010.5 8h.5a2 2 0 012 2 2 2 0 104 0 2 2 0 012-2h1.064M15 20.488V18a2 2 0 012-2h3.064M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                    </div>
                    <div>
                        <h3 class="font-semibold text-slate-900">Public</h3>
                        <span class="text-xs text-slate-600 font-medium">Accès libre</span>
                    </div>
                </div>
                <ul class="space-y-2 text-sm text-slate-600">
                    <li>• Consultation du catalogue</li>
                    <li>• Accès aux données publiques</li>
                    <li>• Visualisation de la carte</li>
                    <li>• Téléchargement open data</li>
                    <li>• API publique (lecture)</li>
                </ul>
            </div>
        </div>
    </div>
</section>

<!-- Workflow de Validation -->
<section id="workflow" class="section bg-white">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8 space-y-8">
        <div class="text-center max-w-2xl mx-auto">
            <h2 class="text-2xl sm:text-3xl font-display text-slate-900">Cycle de vie des données</h2>
            <p class="mt-2 text-slate-600">Chaque dataset suit un processus de validation rigoureux avant publication.</p>
        </div>

        <!-- Workflow visuel -->
        <div class="bg-slate-50 rounded-2xl p-8 border border-slate-200">
            <div class="grid grid-cols-2 md:grid-cols-4 lg:grid-cols-7 gap-4">
                <!-- Brouillon -->
                <div class="workflow-step text-center">
                    <div class="w-16 h-16 mx-auto bg-slate-200 rounded-full flex items-center justify-center mb-3">
                        <svg class="w-8 h-8 text-slate-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                        </svg>
                    </div>
                    <h4 class="font-semibold text-slate-900 text-sm">Brouillon</h4>
                    <p class="text-xs text-slate-500 mt-1">Création initiale</p>
                </div>

                <!-- Proposé -->
                <div class="workflow-step text-center">
                    <div class="w-16 h-16 mx-auto bg-blue-100 rounded-full flex items-center justify-center mb-3">
                        <svg class="w-8 h-8 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                        </svg>
                    </div>
                    <h4 class="font-semibold text-slate-900 text-sm">Proposé</h4>
                    <p class="text-xs text-slate-500 mt-1">Soumis</p>
                </div>

                <!-- En révision -->
                <div class="workflow-step text-center">
                    <div class="w-16 h-16 mx-auto bg-amber-100 rounded-full flex items-center justify-center mb-3">
                        <svg class="w-8 h-8 text-amber-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path>
                        </svg>
                    </div>
                    <h4 class="font-semibold text-slate-900 text-sm">En révision</h4>
                    <p class="text-xs text-slate-500 mt-1">Examen</p>
                </div>

                <!-- Validé -->
                <div class="workflow-step text-center">
                    <div class="w-16 h-16 mx-auto bg-cyan-100 rounded-full flex items-center justify-center mb-3">
                        <svg class="w-8 h-8 text-cyan-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                    </div>
                    <h4 class="font-semibold text-slate-900 text-sm">Validé</h4>
                    <p class="text-xs text-slate-500 mt-1">Approuvé</p>
                </div>

                <!-- Publié -->
                <div class="workflow-step text-center">
                    <div class="w-16 h-16 mx-auto bg-green-100 rounded-full flex items-center justify-center mb-3">
                        <svg class="w-8 h-8 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                        </svg>
                    </div>
                    <h4 class="font-semibold text-green-700 text-sm">Publié</h4>
                    <p class="text-xs text-slate-500 mt-1">En ligne</p>
                </div>

                <!-- Rejeté -->
                <div class="workflow-step text-center">
                    <div class="w-16 h-16 mx-auto bg-red-100 rounded-full flex items-center justify-center mb-3">
                        <svg class="w-8 h-8 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                        </svg>
                    </div>
                    <h4 class="font-semibold text-red-700 text-sm">Rejeté</h4>
                    <p class="text-xs text-slate-500 mt-1">À corriger</p>
                </div>

                <!-- Retiré -->
                <div class="workflow-step text-center">
                    <div class="w-16 h-16 mx-auto bg-slate-300 rounded-full flex items-center justify-center mb-3">
                        <svg class="w-8 h-8 text-slate-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 8h14M5 8a2 2 0 110-4h14a2 2 0 110 4M5 8v10a2 2 0 002 2h10a2 2 0 002-2V8m-9 4h4"></path>
                        </svg>
                    </div>
                    <h4 class="font-semibold text-slate-700 text-sm">Retiré</h4>
                    <p class="text-xs text-slate-500 mt-1">Archivé</p>
                </div>
            </div>
        </div>

        <!-- Actions par état -->
        <div class="grid md:grid-cols-2 gap-6">
            <div class="bg-white rounded-xl shadow-sm border border-slate-200 p-6">
                <h3 class="font-semibold text-slate-900 mb-4">Transitions autorisées</h3>
                <div class="space-y-3 text-sm">
                    <div class="flex items-center gap-3">
                        <span class="px-2 py-1 bg-slate-100 text-slate-700 rounded text-xs font-medium">Brouillon</span>
                        <svg class="w-4 h-4 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
                        <span class="px-2 py-1 bg-blue-100 text-blue-700 rounded text-xs font-medium">Proposé</span>
                        <span class="text-slate-500">par Contributeur</span>
                    </div>
                    <div class="flex items-center gap-3">
                        <span class="px-2 py-1 bg-blue-100 text-blue-700 rounded text-xs font-medium">Proposé</span>
                        <svg class="w-4 h-4 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
                        <span class="px-2 py-1 bg-amber-100 text-amber-700 rounded text-xs font-medium">En révision</span>
                        <span class="text-slate-500">par Validateur</span>
                    </div>
                    <div class="flex items-center gap-3">
                        <span class="px-2 py-1 bg-amber-100 text-amber-700 rounded text-xs font-medium">En révision</span>
                        <svg class="w-4 h-4 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
                        <span class="px-2 py-1 bg-cyan-100 text-cyan-700 rounded text-xs font-medium">Validé</span>
                        <span class="text-slate-500">par Validateur</span>
                    </div>
                    <div class="flex items-center gap-3">
                        <span class="px-2 py-1 bg-cyan-100 text-cyan-700 rounded text-xs font-medium">Validé</span>
                        <svg class="w-4 h-4 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
                        <span class="px-2 py-1 bg-green-100 text-green-700 rounded text-xs font-medium">Publié</span>
                        <span class="text-slate-500">par Admin</span>
                    </div>
                </div>
            </div>

            <div class="bg-white rounded-xl shadow-sm border border-slate-200 p-6">
                <h3 class="font-semibold text-slate-900 mb-4">Notifications automatiques</h3>
                <ul class="space-y-3 text-sm text-slate-600">
                    <li class="flex items-start gap-2">
                        <svg class="w-5 h-5 text-blue-500 mt-0.5" fill="currentColor" viewBox="0 0 20 20"><path d="M2.003 5.884L10 9.882l7.997-3.998A2 2 0 0016 4H4a2 2 0 00-1.997 1.884z"></path><path d="M18 8.118l-8 4-8-4V14a2 2 0 002 2h12a2 2 0 002-2V8.118z"></path></svg>
                        <span>Email aux validateurs lors d'une soumission</span>
                    </li>
                    <li class="flex items-start gap-2">
                        <svg class="w-5 h-5 text-blue-500 mt-0.5" fill="currentColor" viewBox="0 0 20 20"><path d="M2.003 5.884L10 9.882l7.997-3.998A2 2 0 0016 4H4a2 2 0 00-1.997 1.884z"></path><path d="M18 8.118l-8 4-8-4V14a2 2 0 002 2h12a2 2 0 002-2V8.118z"></path></svg>
                        <span>Email au contributeur en cas de rejet</span>
                    </li>
                    <li class="flex items-start gap-2">
                        <svg class="w-5 h-5 text-blue-500 mt-0.5" fill="currentColor" viewBox="0 0 20 20"><path d="M2.003 5.884L10 9.882l7.997-3.998A2 2 0 0016 4H4a2 2 0 00-1.997 1.884z"></path><path d="M18 8.118l-8 4-8-4V14a2 2 0 002 2h12a2 2 0 002-2V8.118z"></path></svg>
                        <span>Notification de publication réussie</span>
                    </li>
                    <li class="flex items-start gap-2">
                        <svg class="w-5 h-5 text-blue-500 mt-0.5" fill="currentColor" viewBox="0 0 20 20"><path d="M2.003 5.884L10 9.882l7.997-3.998A2 2 0 0016 4H4a2 2 0 00-1.997 1.884z"></path><path d="M18 8.118l-8 4-8-4V14a2 2 0 002 2h12a2 2 0 002-2V8.118z"></path></svg>
                        <span>Alertes qualité sur les données importées</span>
                    </li>
                </ul>
            </div>
        </div>
    </div>
</section>

<!-- Classification des Données -->
<section id="classification" class="section bg-slate-50">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8 space-y-8">
        <div class="text-center max-w-2xl mx-auto">
            <h2 class="text-2xl sm:text-3xl font-display text-slate-900">Classification des données</h2>
            <p class="mt-2 text-slate-600">Quatre niveaux d'accès pour protéger les données sensibles tout en favorisant l'open data.</p>
        </div>

        <div class="grid md:grid-cols-2 lg:grid-cols-4 gap-6">
            <!-- Public -->
            <div class="bg-white rounded-xl shadow-sm border-2 border-green-200 p-6">
                <div class="flex items-center gap-3 mb-4">
                    <div class="w-12 h-12 bg-green-100 rounded-lg flex items-center justify-center">
                        <svg class="w-6 h-6 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3.055 11H5a2 2 0 012 2v1a2 2 0 002 2 2 2 0 012 2v2.945M8 3.935V5.5A2.5 2.5 0 0010.5 8h.5a2 2 0 012 2 2 2 0 104 0 2 2 0 012-2h1.064M15 20.488V18a2 2 0 012-2h3.064M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                    </div>
                    <div>
                        <h3 class="font-bold text-green-700">PUBLIC</h3>
                        <span class="text-xs text-slate-500">Open Data</span>
                    </div>
                </div>
                <p class="text-sm text-slate-600 mb-4">Données accessibles à tous sans restriction.</p>
                <ul class="space-y-1 text-xs text-slate-500">
                    <li>• Catalogue visible</li>
                    <li>• API ouverte</li>
                    <li>• Téléchargement libre</li>
                    <li>• Licence CC-BY</li>
                </ul>
            </div>

            <!-- Partagé -->
            <div class="bg-white rounded-xl shadow-sm border-2 border-blue-200 p-6">
                <div class="flex items-center gap-3 mb-4">
                    <div class="w-12 h-12 bg-blue-100 rounded-lg flex items-center justify-center">
                        <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path>
                        </svg>
                    </div>
                    <div>
                        <h3 class="font-bold text-blue-700">PARTAGÉ</h3>
                        <span class="text-xs text-slate-500">Institutions</span>
                    </div>
                </div>
                <p class="text-sm text-slate-600 mb-4">Données partagées entre institutions membres.</p>
                <ul class="space-y-1 text-xs text-slate-500">
                    <li>• Accès authentifié</li>
                    <li>• Métadonnées visibles</li>
                    <li>• Export contrôlé</li>
                    <li>• Traçabilité accès</li>
                </ul>
            </div>

            <!-- Sensible -->
            <div class="bg-white rounded-xl shadow-sm border-2 border-amber-200 p-6">
                <div class="flex items-center gap-3 mb-4">
                    <div class="w-12 h-12 bg-amber-100 rounded-lg flex items-center justify-center">
                        <svg class="w-6 h-6 text-amber-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path>
                        </svg>
                    </div>
                    <div>
                        <h3 class="font-bold text-amber-700">SENSIBLE</h3>
                        <span class="text-xs text-slate-500">Restreint</span>
                    </div>
                </div>
                <p class="text-sm text-slate-600 mb-4">Données nécessitant une autorisation spécifique.</p>
                <ul class="space-y-1 text-xs text-slate-500">
                    <li>• Demande d'accès</li>
                    <li>• Approbation requise</li>
                    <li>• Export limité</li>
                    <li>• Audit renforcé</li>
                </ul>
            </div>

            <!-- Restreint -->
            <div class="bg-white rounded-xl shadow-sm border-2 border-red-200 p-6">
                <div class="flex items-center gap-3 mb-4">
                    <div class="w-12 h-12 bg-red-100 rounded-lg flex items-center justify-center">
                        <svg class="w-6 h-6 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path>
                        </svg>
                    </div>
                    <div>
                        <h3 class="font-bold text-red-700">RESTREINT</h3>
                        <span class="text-xs text-slate-500">Confidentiel</span>
                    </div>
                </div>
                <p class="text-sm text-slate-600 mb-4">Données confidentielles à accès très limité.</p>
                <ul class="space-y-1 text-xs text-slate-500">
                    <li>• Accès nominatif</li>
                    <li>• Pas d'export</li>
                    <li>• Chiffrement</li>
                    <li>• Journalisation</li>
                </ul>
            </div>
        </div>
    </div>
</section>

<!-- Règles de Qualité -->
<section id="qualite" class="section bg-white">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8 space-y-8">
        <div class="text-center max-w-2xl mx-auto">
            <h2 class="text-2xl sm:text-3xl font-display text-slate-900">Contrôle qualité</h2>
            <p class="mt-2 text-slate-600">Des règles automatiques et manuelles pour garantir la fiabilité des données.</p>
        </div>

        <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-6">
            <!-- Validité -->
            <div class="bg-white rounded-xl shadow-sm border border-slate-200 p-6">
                <div class="flex items-center gap-3 mb-4">
                    <div class="w-10 h-10 bg-green-100 rounded-lg flex items-center justify-center">
                        <svg class="w-5 h-5 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                    </div>
                    <h3 class="font-semibold text-slate-900">Validité</h3>
                </div>
                <ul class="space-y-2 text-sm text-slate-600">
                    <li>• Valeurs dans les plages admissibles</li>
                    <li>• Format des données conforme</li>
                    <li>• Coordonnées dans la zone CEEAC</li>
                    <li>• Dates cohérentes</li>
                </ul>
            </div>

            <!-- Complétude -->
            <div class="bg-white rounded-xl shadow-sm border border-slate-200 p-6">
                <div class="flex items-center gap-3 mb-4">
                    <div class="w-10 h-10 bg-blue-100 rounded-lg flex items-center justify-center">
                        <svg class="w-5 h-5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01"></path>
                        </svg>
                    </div>
                    <h3 class="font-semibold text-slate-900">Complétude</h3>
                </div>
                <ul class="space-y-2 text-sm text-slate-600">
                    <li>• Taux de valeurs manquantes</li>
                    <li>• Couverture temporelle</li>
                    <li>• Métadonnées renseignées</li>
                    <li>• Champs obligatoires</li>
                </ul>
            </div>

            <!-- Cohérence -->
            <div class="bg-white rounded-xl shadow-sm border border-slate-200 p-6">
                <div class="flex items-center gap-3 mb-4">
                    <div class="w-10 h-10 bg-purple-100 rounded-lg flex items-center justify-center">
                        <svg class="w-5 h-5 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 5a1 1 0 011-1h14a1 1 0 011 1v2a1 1 0 01-1 1H5a1 1 0 01-1-1V5zM4 13a1 1 0 011-1h6a1 1 0 011 1v6a1 1 0 01-1 1H5a1 1 0 01-1-1v-6zM16 13a1 1 0 011-1h2a1 1 0 011 1v6a1 1 0 01-1 1h-2a1 1 0 01-1-1v-6z"></path>
                        </svg>
                    </div>
                    <h3 class="font-semibold text-slate-900">Cohérence</h3>
                </div>
                <ul class="space-y-2 text-sm text-slate-600">
                    <li>• Relations entre tables</li>
                    <li>• Détection des outliers</li>
                    <li>• Continuité temporelle</li>
                    <li>• Logique métier</li>
                </ul>
            </div>

            <!-- Unicité -->
            <div class="bg-white rounded-xl shadow-sm border border-slate-200 p-6">
                <div class="flex items-center gap-3 mb-4">
                    <div class="w-10 h-10 bg-amber-100 rounded-lg flex items-center justify-center">
                        <svg class="w-5 h-5 text-amber-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 21a4 4 0 01-4-4V5a2 2 0 012-2h4a2 2 0 012 2v12a4 4 0 01-4 4zm0 0h12a2 2 0 002-2v-4a2 2 0 00-2-2h-2.343M11 7.343l1.657-1.657a2 2 0 012.828 0l2.829 2.829a2 2 0 010 2.828l-8.486 8.485M7 17h.01"></path>
                        </svg>
                    </div>
                    <h3 class="font-semibold text-slate-900">Unicité</h3>
                </div>
                <ul class="space-y-2 text-sm text-slate-600">
                    <li>• Détection des doublons</li>
                    <li>• Codes uniques</li>
                    <li>• Identifiants distincts</li>
                    <li>• Dédoublonnage</li>
                </ul>
            </div>

            <!-- Actualité -->
            <div class="bg-white rounded-xl shadow-sm border border-slate-200 p-6">
                <div class="flex items-center gap-3 mb-4">
                    <div class="w-10 h-10 bg-cyan-100 rounded-lg flex items-center justify-center">
                        <svg class="w-5 h-5 text-cyan-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                    </div>
                    <h3 class="font-semibold text-slate-900">Actualité</h3>
                </div>
                <ul class="space-y-2 text-sm text-slate-600">
                    <li>• Fraîcheur des données</li>
                    <li>• Fréquence de mise à jour</li>
                    <li>• Délai de publication</li>
                    <li>• Versioning</li>
                </ul>
            </div>

            <!-- Spatialité -->
            <div class="bg-white rounded-xl shadow-sm border border-slate-200 p-6">
                <div class="flex items-center gap-3 mb-4">
                    <div class="w-10 h-10 bg-red-100 rounded-lg flex items-center justify-center">
                        <svg class="w-5 h-5 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path>
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path>
                        </svg>
                    </div>
                    <h3 class="font-semibold text-slate-900">Spatialité</h3>
                </div>
                <ul class="space-y-2 text-sm text-slate-600">
                    <li>• Coordonnées valides</li>
                    <li>• SRID correct (EPSG:4326)</li>
                    <li>• Zone géographique</li>
                    <li>• Topologie</li>
                </ul>
            </div>
        </div>

        <!-- Score qualité -->
        <div class="bg-gradient-to-r from-blue-50 to-indigo-50 rounded-2xl p-8 border border-blue-200">
            <div class="flex flex-col md:flex-row items-center gap-6">
                <div class="flex-shrink-0">
                    <div class="w-24 h-24 bg-white rounded-full flex items-center justify-center shadow-lg border-4 border-blue-200">
                        <span class="text-3xl font-bold text-blue-600">85%</span>
                    </div>
                </div>
                <div>
                    <h3 class="text-xl font-semibold text-slate-900 mb-2">Score de qualité moyen</h3>
                    <p class="text-slate-600">Chaque dataset reçoit un score de qualité pondéré basé sur les 6 dimensions. Un score minimum de 70% est requis pour la publication. Les règles sont configurables par catégorie de données.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Partenaires Institutionnels -->
<section id="partenaires" class="section bg-slate-50">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8 space-y-8">
        <div class="text-center max-w-2xl mx-auto">
            <h2 class="text-2xl sm:text-3xl font-display text-slate-900">Partenaires institutionnels</h2>
            <p class="mt-2 text-slate-600">Un réseau d'institutions engagées pour la gestion durable des ressources en eau.</p>
        </div>

        <!-- États membres -->
        <div class="bg-white rounded-xl shadow-sm border border-slate-200 p-6">
            <h3 class="font-semibold text-slate-900 mb-4 flex items-center gap-2">
                <svg class="w-5 h-5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 21v-4m0 0V5a2 2 0 012-2h6.5l1 1H21l-3 6 3 6h-8.5l-1-1H5a2 2 0 00-2 2zm9-13.5V9"></path>
                </svg>
                11 États membres de la CEEAC
            </h3>
            <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-6 gap-3">
                @php
                    $countries = ['Angola', 'Burundi', 'Cameroun', 'Congo', 'Gabon', 'Guinée équatoriale', 'RDC', 'RCA', 'Rwanda', 'São Tomé-et-Príncipe', 'Tchad'];
                @endphp
                @foreach($countries as $country)
                <div class="bg-slate-50 rounded-lg px-3 py-2 text-center text-sm font-medium text-slate-700">
                    {{ $country }}
                </div>
                @endforeach
            </div>
        </div>

        <!-- Types de partenaires -->
        <div class="grid md:grid-cols-2 lg:grid-cols-4 gap-6">
            <div class="bg-white rounded-xl shadow-sm border border-slate-200 p-6 text-center">
                <div class="w-16 h-16 mx-auto bg-blue-100 rounded-full flex items-center justify-center mb-4">
                    <svg class="w-8 h-8 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path>
                    </svg>
                </div>
                <h3 class="font-semibold text-slate-900">Ministères</h3>
                <p class="text-sm text-slate-600 mt-2">Ministères de l'eau et de l'environnement des États membres</p>
            </div>

            <div class="bg-white rounded-xl shadow-sm border border-slate-200 p-6 text-center">
                <div class="w-16 h-16 mx-auto bg-green-100 rounded-full flex items-center justify-center mb-4">
                    <svg class="w-8 h-8 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 18.657A8 8 0 016.343 7.343S7 9 9 10c0-2 .5-5 2.986-7C14 5 16.09 5.777 17.656 7.343A7.975 7.975 0 0120 13a7.975 7.975 0 01-2.343 5.657z"></path>
                    </svg>
                </div>
                <h3 class="font-semibold text-slate-900">Organismes de bassin</h3>
                <p class="text-sm text-slate-600 mt-2">CICOS, ABN, CBLT et autres autorités de bassin</p>
            </div>

            <div class="bg-white rounded-xl shadow-sm border border-slate-200 p-6 text-center">
                <div class="w-16 h-16 mx-auto bg-purple-100 rounded-full flex items-center justify-center mb-4">
                    <svg class="w-8 h-8 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path>
                    </svg>
                </div>
                <h3 class="font-semibold text-slate-900">Recherche</h3>
                <p class="text-sm text-slate-600 mt-2">Instituts de recherche et universités partenaires</p>
            </div>

            <div class="bg-white rounded-xl shadow-sm border border-slate-200 p-6 text-center">
                <div class="w-16 h-16 mx-auto bg-amber-100 rounded-full flex items-center justify-center mb-4">
                    <svg class="w-8 h-8 text-amber-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 12a9 9 0 01-9 9m9-9a9 9 0 00-9-9m9 9H3m9 9a9 9 0 01-9-9m9 9c1.657 0 3-4.03 3-9s-1.343-9-3-9m0 18c-1.657 0-3-4.03-3-9s1.343-9 3-9m-9 9a9 9 0 019-9"></path>
                    </svg>
                </div>
                <h3 class="font-semibold text-slate-900">Partenaires techniques</h3>
                <p class="text-sm text-slate-600 mt-2">AFD, Banque mondiale, GIZ, UNESCO et ONG</p>
            </div>
        </div>
    </div>
</section>

<!-- Documents de Référence -->
<section class="section bg-white">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8 space-y-8">
        <div class="text-center max-w-2xl mx-auto">
            <h2 class="text-2xl sm:text-3xl font-display text-slate-900">Documents de référence</h2>
            <p class="mt-2 text-slate-600">Cadre réglementaire et documentation technique.</p>
        </div>

        <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-6">
            <a href="{{ route('documentation.show', 'submission') }}" class="group bg-white rounded-xl shadow-sm border border-slate-200 p-6 hover:shadow-md hover:border-blue-300 transition">
                <div class="flex items-start gap-4">
                    <div class="w-12 h-12 bg-blue-100 rounded-lg flex items-center justify-center flex-shrink-0 group-hover:bg-blue-200 transition">
                        <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                        </svg>
                    </div>
                    <div>
                        <h3 class="font-semibold text-slate-900 group-hover:text-blue-600 transition">Guide de soumission</h3>
                        <p class="text-sm text-slate-600 mt-1">Processus de dépôt et validation des datasets</p>
                    </div>
                </div>
            </a>

            <a href="{{ route('documentation.show', 'metadata') }}" class="group bg-white rounded-xl shadow-sm border border-slate-200 p-6 hover:shadow-md hover:border-blue-300 transition">
                <div class="flex items-start gap-4">
                    <div class="w-12 h-12 bg-green-100 rounded-lg flex items-center justify-center flex-shrink-0 group-hover:bg-green-200 transition">
                        <svg class="w-6 h-6 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"></path>
                        </svg>
                    </div>
                    <div>
                        <h3 class="font-semibold text-slate-900 group-hover:text-blue-600 transition">Modèle de métadonnées</h3>
                        <p class="text-sm text-slate-600 mt-1">Standard ISO 19115 et champs requis</p>
                    </div>
                </div>
            </a>

            <a href="{{ route('documentation.show', 'validation') }}" class="group bg-white rounded-xl shadow-sm border border-slate-200 p-6 hover:shadow-md hover:border-blue-300 transition">
                <div class="flex items-start gap-4">
                    <div class="w-12 h-12 bg-amber-100 rounded-lg flex items-center justify-center flex-shrink-0 group-hover:bg-amber-200 transition">
                        <svg class="w-6 h-6 text-amber-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"></path>
                        </svg>
                    </div>
                    <div>
                        <h3 class="font-semibold text-slate-900 group-hover:text-blue-600 transition">Procédure de validation</h3>
                        <p class="text-sm text-slate-600 mt-1">Étapes de contrôle et délais</p>
                    </div>
                </div>
            </a>

            <a href="{{ route('documentation.show', 'api') }}" class="group bg-white rounded-xl shadow-sm border border-slate-200 p-6 hover:shadow-md hover:border-blue-300 transition">
                <div class="flex items-start gap-4">
                    <div class="w-12 h-12 bg-purple-100 rounded-lg flex items-center justify-center flex-shrink-0 group-hover:bg-purple-200 transition">
                        <svg class="w-6 h-6 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 20l4-16m4 4l4 4-4 4M6 16l-4-4 4-4"></path>
                        </svg>
                    </div>
                    <div>
                        <h3 class="font-semibold text-slate-900 group-hover:text-blue-600 transition">Guide API</h3>
                        <p class="text-sm text-slate-600 mt-1">Authentification et endpoints</p>
                    </div>
                </div>
            </a>

            <a href="{{ route('legal') }}" class="group bg-white rounded-xl shadow-sm border border-slate-200 p-6 hover:shadow-md hover:border-blue-300 transition">
                <div class="flex items-start gap-4">
                    <div class="w-12 h-12 bg-slate-100 rounded-lg flex items-center justify-center flex-shrink-0 group-hover:bg-slate-200 transition">
                        <svg class="w-6 h-6 text-slate-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 6l3 1m0 0l-3 9a5.002 5.002 0 006.001 0M6 7l3 9M6 7l6-2m6 2l3-1m-3 1l-3 9a5.002 5.002 0 006.001 0M18 7l3 9m-3-9l-6-2m0-2v2m0 16V5m0 16H9m3 0h3"></path>
                        </svg>
                    </div>
                    <div>
                        <h3 class="font-semibold text-slate-900 group-hover:text-blue-600 transition">Mentions légales</h3>
                        <p class="text-sm text-slate-600 mt-1">Cadre juridique et licences</p>
                    </div>
                </div>
            </a>

            <a href="{{ route('privacy') }}" class="group bg-white rounded-xl shadow-sm border border-slate-200 p-6 hover:shadow-md hover:border-blue-300 transition">
                <div class="flex items-start gap-4">
                    <div class="w-12 h-12 bg-red-100 rounded-lg flex items-center justify-center flex-shrink-0 group-hover:bg-red-200 transition">
                        <svg class="w-6 h-6 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path>
                        </svg>
                    </div>
                    <div>
                        <h3 class="font-semibold text-slate-900 group-hover:text-blue-600 transition">Confidentialité</h3>
                        <p class="text-sm text-slate-600 mt-1">Protection des données personnelles</p>
                    </div>
                </div>
            </a>
        </div>
    </div>
</section>

<!-- CTA Final -->
<section class="section bg-gradient-to-r from-blue-600 to-indigo-700">
    <div class="mx-auto max-w-4xl px-4 sm:px-6 lg:px-8 text-center">
        <h2 class="text-2xl sm:text-3xl font-display text-white">Besoin d'assistance ?</h2>
        <p class="mt-4 text-lg text-blue-100">Notre équipe technique est disponible pour accompagner votre intégration au système.</p>
        <div class="mt-8 flex flex-wrap justify-center gap-4">
            <a href="{{ route('contact.create') }}" class="inline-flex items-center px-6 py-3 bg-white text-blue-600 font-semibold rounded-lg hover:bg-blue-50 transition">
                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path>
                </svg>
                Nous contacter
            </a>
            <a href="{{ route('documentation.index') }}" class="inline-flex items-center px-6 py-3 bg-blue-500 text-white font-semibold rounded-lg hover:bg-blue-400 transition">
                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path>
                </svg>
                Documentation
            </a>
        </div>
    </div>
</section>
@endsection
