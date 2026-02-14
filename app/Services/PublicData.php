<?php

namespace App\Services;

class PublicData
{
    public static function stats(): array
    {
        return [
            [
                'label' => __('portal.stats.datasets'),
                'value' => '128',
                'trend' => '+12%',
            ],
            [
                'label' => __('portal.stats.stations'),
                'value' => '1,740',
                'trend' => '+4%',
            ],
            [
                'label' => __('portal.stats.basins'),
                'value' => '24',
                'trend' => '+1',
            ],
            [
                'label' => __('portal.stats.updates'),
                'value' => '7',
                'trend' => __('portal.stats.last_30_days'),
            ],
        ];
    }

    public static function modules(): array
    {
        return [
            [
                'title' => __('portal.modules.catalogue.title'),
                'description' => __('portal.modules.catalogue.description'),
                'route' => 'catalogue.index',
            ],
            [
                'title' => __('portal.modules.map.title'),
                'description' => __('portal.modules.map.description'),
                'route' => 'map.index',
            ],
            [
                'title' => __('portal.modules.indicators.title'),
                'description' => __('portal.modules.indicators.description'),
                'route' => 'indicators.index',
            ],
            [
                'title' => __('portal.modules.imports.title'),
                'description' => __('portal.modules.imports.description'),
                'route' => 'documentation.index',
            ],
            [
                'title' => __('portal.modules.api.title'),
                'description' => __('portal.modules.api.description'),
                'route' => 'api.index',
            ],
            [
                'title' => __('portal.modules.governance.title'),
                'description' => __('portal.modules.governance.description'),
                'route' => 'governance',
            ],
        ];
    }

    public static function updates(): array
    {
        return [
            [
                'title' => __('portal.updates.items.0.title'),
                'summary' => __('portal.updates.items.0.summary'),
                'date' => '2026-01-22',
                'tag' => __('portal.updates.tags.dataset'),
            ],
            [
                'title' => __('portal.updates.items.1.title'),
                'summary' => __('portal.updates.items.1.summary'),
                'date' => '2026-01-18',
                'tag' => __('portal.updates.tags.station'),
            ],
            [
                'title' => __('portal.updates.items.2.title'),
                'summary' => __('portal.updates.items.2.summary'),
                'date' => '2026-01-12',
                'tag' => __('portal.updates.tags.policy'),
            ],
            [
                'title' => __('portal.updates.items.3.title'),
                'summary' => __('portal.updates.items.3.summary'),
                'date' => '2026-01-05',
                'tag' => __('portal.updates.tags.api'),
            ],
            [
                'title' => __('portal.updates.items.4.title'),
                'summary' => __('portal.updates.items.4.summary'),
                'date' => '2025-12-28',
                'tag' => __('portal.updates.tags.map'),
            ],
        ];
    }

    public static function datasets(): array
    {
        return [
            [
                'id' => 1,
                'slug' => 'stations-hydrometriques-2025',
                'title' => 'Stations hydrométriques 2025',
                'summary' => 'Localisation, statut et métadonnées principales des stations actives.',
                'theme' => 'Hydrométrie',
                'status' => 'publié',
                'license' => 'CC-BY 4.0',
                'coverage' => 'CEEAC',
                'formats' => ['CSV', 'GeoJSON'],
                'updated_at' => '2026-01-20',
                'owner' => 'Unité SIG CEEAC',
            ],
            [
                'id' => 2,
                'slug' => 'precipitations-mensuelles-2024',
                'title' => 'Précipitations mensuelles 2024',
                'summary' => 'Moyennes mensuelles sur le réseau de référence.',
                'theme' => 'Climat',
                'status' => 'publié',
                'license' => 'CC-BY 4.0',
                'coverage' => 'Régional',
                'formats' => ['CSV', 'NetCDF'],
                'updated_at' => '2026-01-11',
                'owner' => 'Observatoire climat',
            ],
            [
                'id' => 3,
                'slug' => 'niveaux-nappes-2025',
                'title' => 'Niveaux des nappes 2025',
                'summary' => 'Niveaux piézométriques et tendances par bassin.',
                'theme' => 'Eaux souterraines',
                'status' => 'en_révision',
                'license' => 'CC-BY 4.0',
                'coverage' => 'CEEAC',
                'formats' => ['CSV'],
                'updated_at' => '2026-01-08',
                'owner' => 'Direction hydrologie',
            ],
            [
                'id' => 4,
                'slug' => 'qualite-eau-urbain-2025',
                'title' => 'Qualité de l\'eau - zones urbaines 2025',
                'summary' => 'Indicateurs physico-chimiques par point de suivi.',
                'theme' => 'Qualité',
                'status' => 'publié',
                'license' => 'ODC-BY',
                'coverage' => 'Urbain',
                'formats' => ['CSV', 'XLSX'],
                'updated_at' => '2026-01-15',
                'owner' => 'Laboratoire régional',
            ],
            [
                'id' => 5,
                'slug' => 'bassins-transfrontaliers',
                'title' => 'Bassins transfrontaliers',
                'summary' => 'Périmètres officiels des bassins partagés.',
                'theme' => 'SIG',
                'status' => 'publié',
                'license' => 'CC-BY 4.0',
                'coverage' => 'Régional',
                'formats' => ['SHP', 'GeoPackage'],
                'updated_at' => '2025-12-18',
                'owner' => 'Unité SIG CEEAC',
            ],
            [
                'id' => 6,
                'slug' => 'consommation-eau-agricole',
                'title' => 'Consommation d\'eau agricole',
                'summary' => 'Estimation des prélèvements agricoles par région.',
                'theme' => 'Usage',
                'status' => 'publié',
                'license' => 'CC-BY 4.0',
                'coverage' => 'Régional',
                'formats' => ['CSV'],
                'updated_at' => '2025-12-10',
                'owner' => 'Service statistique',
            ],
            [
                'id' => 7,
                'slug' => 'debits-rivieres-2025',
                'title' => 'Débits des rivières 2025',
                'summary' => 'Séries temporelles consolidées par station.',
                'theme' => 'Hydrométrie',
                'status' => 'publié',
                'license' => 'CC-BY 4.0',
                'coverage' => 'CEEAC',
                'formats' => ['CSV', 'Parquet'],
                'updated_at' => '2026-01-02',
                'owner' => 'Observatoire hydrologie',
            ],
            [
                'id' => 8,
                'slug' => 'zones-inondables-2023',
                'title' => 'Zones inondables 2023',
                'summary' => 'Carte des zones à risque d\'inondation.',
                'theme' => 'Risque',
                'status' => 'publié',
                'license' => 'CC-BY 4.0',
                'coverage' => 'Régional',
                'formats' => ['GeoJSON'],
                'updated_at' => '2025-11-20',
                'owner' => 'Protection civile',
            ],
            [
                'id' => 9,
                'slug' => 'qualite-eau-rurale-2024',
                'title' => 'Qualité de l\'eau - zones rurales 2024',
                'summary' => 'Bilan annuel des analyses rurales.',
                'theme' => 'Qualité',
                'status' => 'publié',
                'license' => 'ODC-BY',
                'coverage' => 'Rural',
                'formats' => ['CSV'],
                'updated_at' => '2025-11-05',
                'owner' => 'Laboratoire régional',
            ],
            [
                'id' => 10,
                'slug' => 'infrastructures-hydrauliques',
                'title' => 'Infrastructures hydrauliques',
                'summary' => 'Inventaire des infrastructures majeures.',
                'theme' => 'Infrastructures',
                'status' => 'en_révision',
                'license' => 'CC-BY 4.0',
                'coverage' => 'Régional',
                'formats' => ['CSV', 'GeoJSON'],
                'updated_at' => '2025-10-28',
                'owner' => 'Direction infrastructures',
            ],
        ];
    }

    public static function partners(): array
    {
        return [
            ['name' => 'CEEAC', 'type' => 'institution'],
            ['name' => 'OBN', 'type' => 'observatoire'],
            ['name' => 'AFD', 'type' => 'bailleur'],
            ['name' => 'Banque mondiale', 'type' => 'bailleur'],
            ['name' => 'UNESCO', 'type' => 'partenaire'],
        ];
    }

    public static function memberStates(): array
    {
        return [
            'Angola',
            'Burundi',
            'Cameroun',
            'Congo',
            'Gabon',
            'Guinée équatoriale',
            'RDC',
            'RCA',
            'Rwanda',
            'São Tomé-et-Príncipe',
            'Tchad',
        ];
    }

    public static function navItems(): array
    {
        return [
            ['label' => __('portal.nav.home'), 'route' => 'home'],
            ['label' => __('portal.nav.about'), 'route' => 'about'],
            ['label' => __('portal.nav.governance'), 'route' => 'governance'],
            ['label' => __('portal.nav.catalogue'), 'route' => 'catalogue.index'],
            ['label' => __('portal.nav.map'), 'route' => 'map.index'],
            ['label' => __('portal.nav.indicators'), 'route' => 'indicators.index'],
            ['label' => __('portal.nav.api'), 'route' => 'api.index'],
            ['label' => __('portal.nav.documentation'), 'route' => 'documentation.index'],
            ['label' => __('portal.nav.states'), 'route' => 'states.index'],
            ['label' => __('portal.nav.contact'), 'route' => 'contact.create'],
        ];
    }
}

