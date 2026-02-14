<?php

return [
    'url' => env('GEOSERVER_BASE_URL', env('GEOSERVER_URL', 'http://localhost:8080/geoserver')),
    'username' => env('GEOSERVER_USER', env('GEOSERVER_USERNAME', 'admin')),
    'password' => env('GEOSERVER_PASSWORD', env('GEOSERVER_PASS', 'geoserver')),

    'workspace' => env('GEOSERVER_WORKSPACE', env('GEOSERVER_WORKSPACE_DEFAULT', 'sirgre_ac')),
    'workspace_default' => env('GEOSERVER_WORKSPACE_DEFAULT', env('GEOSERVER_WORKSPACE', 'sirgre_ac')),
    'datastore' => env('GEOSERVER_DATASTORE', 'postgis_sir_gre_ac'),

    'postgis' => [
        'host' => env('DB_HOST', '127.0.0.1'),
        'port' => env('DB_PORT', '5432'),
        'database' => env('DB_DATABASE', 'sirgre_ac'),
        'schema' => env('DB_SCHEMA', 'public'),
        'user' => env('DB_USERNAME', 'postgres'),
        'password' => env('DB_PASSWORD', ''),
    ],

    'services' => [
        'wms' => [
            'enabled' => true,
            'version' => '1.3.0',
            'format' => 'image/png',
        ],
        'wfs' => [
            'enabled' => true,
            'version' => '2.0.0',
            'format' => 'application/json',
        ],
        'wcs' => [
            'enabled' => false,
            'version' => '2.0.1',
        ],
        'wmts' => [
            'enabled' => true,
            'version' => '1.0.0',
            'format' => 'image/png',
        ],
    ],

    'default_styles' => [
        'point' => 'point',
        'line' => 'line',
        'polygon' => 'polygon',
        'station' => 'sirgre_station',
        'basin' => 'sirgre_basin',
        'infrastructure' => 'sirgre_infrastructure',
    ],

    'layers' => [
        'stations' => [
            'table' => 'stations',
            'geometry_column' => 'geom',
            'srid' => 4326,
            'default_style' => 'sirgre_station',
        ],
        'infrastructures' => [
            'table' => 'infrastructures',
            'geometry_column' => 'geom',
            'srid' => 4326,
            'default_style' => 'sirgre_infrastructure',
        ],
        'basins' => [
            'table' => 'basins',
            'geometry_column' => 'geom',
            'srid' => 4326,
            'default_style' => 'sirgre_basin',
        ],
        'sub_basins' => [
            'table' => 'sub_basins',
            'geometry_column' => 'geom',
            'srid' => 4326,
            'default_style' => 'sirgre_basin',
        ],
        'river_segments' => [
            'table' => 'river_segments',
            'geometry_column' => 'geom',
            'srid' => 4326,
            'default_style' => 'line',
        ],
        'admin_units' => [
            'table' => 'admin_units',
            'geometry_column' => 'geom',
            'srid' => 4326,
            'default_style' => 'polygon',
        ],
    ],

    'cache' => [
        'enabled' => true,
        'ttl' => 3600,
        'tile_cache' => true,
    ],

    'timeout' => [
        'connect' => (int) env('GEOSERVER_CONNECT_TIMEOUT', 10),
        'request' => (int) env('GEOSERVER_REQUEST_TIMEOUT', 30),
    ],

    'ssl' => [
        'verify' => filter_var(env('GEOSERVER_VERIFY_SSL', true), FILTER_VALIDATE_BOOL),
        'ca_bundle' => env('GEOSERVER_CA_BUNDLE'),
    ],

    'performance' => [
        'wfs_default_page_size' => (int) env('GEOSERVER_WFS_DEFAULT_PAGE_SIZE', 100),
        'wfs_max_page_size' => (int) env('GEOSERVER_WFS_MAX_PAGE_SIZE', 1000),
    ],

    'sync' => [
        'retry_times' => (int) env('GEOSERVER_SYNC_RETRY_TIMES', 3),
        'retry_sleep_ms' => (int) env('GEOSERVER_SYNC_RETRY_SLEEP_MS', 300),
        'default_page_size' => (int) env('GEOSERVER_SYNC_DEFAULT_PAGE_SIZE', 500),
        'max_pages' => (int) env('GEOSERVER_SYNC_MAX_PAGES', 10000),
        'queue' => env('GEOSERVER_SYNC_QUEUE', 'sync'),
    ],
];
