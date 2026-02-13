<?php

/**
 * SIR-GRE-AC - Configuration GeoServer
 * Intégration avec les services OGC (WMS/WFS/WCS)
 */

return [

    /*
    |--------------------------------------------------------------------------
    | GeoServer Connection
    |--------------------------------------------------------------------------
    */

    'url' => env('GEOSERVER_URL', 'http://localhost:8080/geoserver'),
    'username' => env('GEOSERVER_USERNAME', 'admin'),
    'password' => env('GEOSERVER_PASSWORD', 'geoserver'),

    /*
    |--------------------------------------------------------------------------
    | Workspace Configuration
    |--------------------------------------------------------------------------
    */

    'workspace' => env('GEOSERVER_WORKSPACE', 'sirgre_ac'),
    'datastore' => env('GEOSERVER_DATASTORE', 'postgis_store'),

    /*
    |--------------------------------------------------------------------------
    | PostGIS Datastore Configuration (for GeoServer)
    |--------------------------------------------------------------------------
    */

    'postgis' => [
        'host' => env('DB_HOST', '127.0.0.1'),
        'port' => env('DB_PORT', '5432'),
        'database' => env('DB_DATABASE', 'sirgre_ac'),
        'schema' => env('DB_SCHEMA', 'public'),
        'user' => env('DB_USERNAME', 'postgres'),
        'password' => env('DB_PASSWORD', ''),
    ],

    /*
    |--------------------------------------------------------------------------
    | OGC Services Endpoints
    |--------------------------------------------------------------------------
    */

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
    ],

    /*
    |--------------------------------------------------------------------------
    | Default Layer Styles
    |--------------------------------------------------------------------------
    */

    'default_styles' => [
        'point' => 'point',
        'line' => 'line',
        'polygon' => 'polygon',
        'station' => 'sirgre_station',
        'basin' => 'sirgre_basin',
        'infrastructure' => 'sirgre_infrastructure',
    ],

    /*
    |--------------------------------------------------------------------------
    | Layer Configuration
    |--------------------------------------------------------------------------
    */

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

    /*
    |--------------------------------------------------------------------------
    | Cache Configuration
    |--------------------------------------------------------------------------
    */

    'cache' => [
        'enabled' => true,
        'ttl' => 3600, // 1 hour
        'tile_cache' => true,
    ],

    /*
    |--------------------------------------------------------------------------
    | Timeout Settings
    |--------------------------------------------------------------------------
    */

    'timeout' => [
        'connect' => 10,
        'request' => 30,
    ],

];
