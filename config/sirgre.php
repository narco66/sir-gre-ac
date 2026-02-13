<?php

/**
 * SIR-GRE-AC - Configuration principale
 * Système d'Information Régional de Gestion des Ressources en Eau de l'Afrique Centrale
 */

return [

    /*
    |--------------------------------------------------------------------------
    | Application Metadata
    |--------------------------------------------------------------------------
    */

    'name' => 'SIR-GRE-AC',
    'full_name' => "Système d'Information Régional de Gestion des Ressources en Eau de l'Afrique Centrale",
    'organization' => 'Commission de la CEEAC - DATI',
    'version' => '1.0.0',

    /*
    |--------------------------------------------------------------------------
    | Data Classification Levels
    |--------------------------------------------------------------------------
    | Niveaux de classification des données selon le cahier des charges
    */

    'classification_levels' => [
        'public' => [
            'label' => 'Public',
            'description' => 'Données diffusables librement',
            'color' => 'green',
            'export_allowed' => true,
        ],
        'shared' => [
            'label' => 'Partagé',
            'description' => 'Accès restreint entre institutions',
            'color' => 'blue',
            'export_allowed' => true,
        ],
        'sensitive' => [
            'label' => 'Sensible',
            'description' => 'Accès contrôlé avec justification',
            'color' => 'orange',
            'export_allowed' => false,
        ],
        'restricted' => [
            'label' => 'Restreint',
            'description' => 'Accès très limité',
            'color' => 'red',
            'export_allowed' => false,
        ],
    ],

    'default_classification' => env('DEFAULT_DATA_CLASSIFICATION', 'shared'),

    /*
    |--------------------------------------------------------------------------
    | Dataset Workflow States
    |--------------------------------------------------------------------------
    | États du workflow de validation/publication
    */

    'workflow_states' => [
        'draft' => [
            'label' => 'Brouillon',
            'color' => 'gray',
            'icon' => 'pencil',
        ],
        'proposed' => [
            'label' => 'Proposé',
            'color' => 'yellow',
            'icon' => 'clock',
        ],
        'in_review' => [
            'label' => 'En revue',
            'color' => 'blue',
            'icon' => 'eye',
        ],
        'validated' => [
            'label' => 'Validé',
            'color' => 'indigo',
            'icon' => 'check',
        ],
        'published' => [
            'label' => 'Publié',
            'color' => 'green',
            'icon' => 'globe',
        ],
        'rejected' => [
            'label' => 'Rejeté',
            'color' => 'red',
            'icon' => 'x-circle',
        ],
        'retired' => [
            'label' => 'Retiré',
            'color' => 'gray',
            'icon' => 'archive',
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | Workflow Actions
    |--------------------------------------------------------------------------
    */

    'workflow_actions' => [
        'submit' => 'Soumettre',
        'review' => 'Mettre en revue',
        'validate' => 'Valider',
        'reject' => 'Rejeter',
        'publish' => 'Publier',
        'retire' => 'Retirer',
        'restore' => 'Restaurer',
    ],

    /*
    |--------------------------------------------------------------------------
    | Institution Types
    |--------------------------------------------------------------------------
    */

    'institution_types' => [
        'commission' => 'Commission régionale',
        'ministry' => 'Ministère',
        'agency' => 'Agence nationale',
        'basin_org' => 'Organisme de bassin',
        'partner' => 'Partenaire technique',
        'research' => 'Institut de recherche',
        'ngo' => 'ONG',
        'other' => 'Autre',
    ],

    /*
    |--------------------------------------------------------------------------
    | Station Types
    |--------------------------------------------------------------------------
    */

    'station_types' => [
        'hydrometric' => 'Hydrométrique',
        'pluviometric' => 'Pluviométrique',
        'quality' => 'Qualité de l\'eau',
        'piezometric' => 'Piézométrique',
        'meteorological' => 'Météorologique',
        'limnimetric' => 'Limnimétrique',
        'multi' => 'Multi-paramètres',
    ],

    /*
    |--------------------------------------------------------------------------
    | Infrastructure Types
    |--------------------------------------------------------------------------
    */

    'infrastructure_types' => [
        'dam' => 'Barrage',
        'reservoir' => 'Retenue',
        'hydropower' => 'Centrale hydroélectrique',
        'pumping_station' => 'Station de pompage',
        'treatment_plant' => 'Station de traitement',
        'intake' => 'Prise d\'eau',
        'canal' => 'Canal',
        'irrigation' => 'Périmètre irrigué',
        'borehole' => 'Forage',
        'spring' => 'Source aménagée',
        'other' => 'Autre',
    ],

    /*
    |--------------------------------------------------------------------------
    | Parameter Categories
    |--------------------------------------------------------------------------
    */

    'parameter_categories' => [
        'hydrology' => 'Hydrologie',
        'quality' => 'Qualité de l\'eau',
        'climate' => 'Climatologie',
        'groundwater' => 'Eaux souterraines',
        'usage' => 'Usages',
    ],

    /*
    |--------------------------------------------------------------------------
    | Quality Rule Categories
    |--------------------------------------------------------------------------
    */

    'quality_rule_categories' => [
        'validity' => 'Validité (type, format, plage)',
        'completeness' => 'Complétude (champs obligatoires)',
        'consistency' => 'Cohérence (inter-tables)',
        'uniqueness' => 'Unicité (pas de doublons)',
        'timeliness' => 'Actualité (dates)',
        'spatial' => 'Cohérence spatiale',
    ],

    'quality_severity_levels' => [
        'info' => ['label' => 'Information', 'color' => 'blue'],
        'warning' => ['label' => 'Avertissement', 'color' => 'yellow'],
        'critical' => ['label' => 'Critique', 'color' => 'red'],
    ],

    /*
    |--------------------------------------------------------------------------
    | Import Configuration
    |--------------------------------------------------------------------------
    */

    'import' => [
        'max_file_size' => 50 * 1024 * 1024, // 50 MB
        'allowed_extensions' => ['csv', 'xlsx', 'xls', 'geojson', 'json', 'shp', 'zip'],
        'chunk_size' => 1000,
        'staging_retention_days' => 90,
    ],

    /*
    |--------------------------------------------------------------------------
    | Export Configuration
    |--------------------------------------------------------------------------
    */

    'export' => [
        'max_records' => 100000,
        'formats' => ['csv', 'xlsx', 'geojson', 'json'],
    ],

    /*
    |--------------------------------------------------------------------------
    | API Configuration
    |--------------------------------------------------------------------------
    */

    'api' => [
        'version' => env('API_VERSION', 'v1'),
        'rate_limit' => env('API_RATE_LIMIT_PER_MINUTE', 60),
        'pagination' => [
            'default' => 25,
            'max' => 100,
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | Audit Configuration
    |--------------------------------------------------------------------------
    */

    'audit' => [
        'enabled' => env('AUDIT_LOG_ENABLED', true),
        'retention_days' => env('AUDIT_LOG_RETENTION_DAYS', 365),
        'tracked_events' => [
            'create',
            'update',
            'delete',
            'import',
            'export',
            'validate',
            'publish',
            'login',
            'logout',
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | GIS Configuration
    |--------------------------------------------------------------------------
    */

    'gis' => [
        'default_srid' => 4326, // WGS84
        'supported_srids' => [4326, 32632, 32633, 32634], // WGS84 + UTM zones Afrique Centrale
        'geometry_types' => ['POINT', 'LINESTRING', 'POLYGON', 'MULTIPOINT', 'MULTILINESTRING', 'MULTIPOLYGON'],
    ],

    /*
    |--------------------------------------------------------------------------
    | Temporal Series Configuration
    |--------------------------------------------------------------------------
    */

    'timeseries' => [
        'aggregation_periods' => [
            'hourly' => 'Horaire',
            'daily' => 'Journalier',
            'monthly' => 'Mensuel',
            'yearly' => 'Annuel',
        ],
        'default_period' => 'daily',
    ],

    /*
    |--------------------------------------------------------------------------
    | Supported Countries (CEEAC Member States)
    |--------------------------------------------------------------------------
    */

    'member_states' => [
        'AO' => 'Angola',
        'BI' => 'Burundi',
        'CM' => 'Cameroun',
        'CF' => 'République Centrafricaine',
        'TD' => 'Tchad',
        'CG' => 'Congo',
        'CD' => 'République Démocratique du Congo',
        'GQ' => 'Guinée Équatoriale',
        'GA' => 'Gabon',
        'RW' => 'Rwanda',
        'ST' => 'São Tomé-et-Príncipe',
    ],

];
