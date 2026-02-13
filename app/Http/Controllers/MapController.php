<?php

namespace App\Http\Controllers;

use App\Models\GisLayer;
use App\Models\Station;
use App\Models\Basin;
use App\Models\Country;

class MapController extends Controller
{
    public function index()
    {
        // Récupérer les couches GIS actives et publiques
        $gisLayers = GisLayer::where('status', 'active')
            ->orderBy('name')
            ->get();

        // Récupérer les stations avec coordonnées
        $stations = Station::whereNotNull('latitude')
            ->whereNotNull('longitude')
            ->with(['country', 'basin'])
            ->get()
            ->map(fn($s) => [
                'id' => $s->id,
                'name' => $s->name,
                'code' => $s->code,
                'type' => $s->type?->value ?? 'hydrometric',
                'lat' => $s->latitude,
                'lng' => $s->longitude,
                'country' => $s->country?->name,
                'basin' => $s->basin?->name,
            ]);

        // Bassins pour le filtre
        $basins = Basin::orderBy('name')->get(['id', 'name']);

        // Pays pour le filtre
        $countries = Country::orderBy('name')->get(['id', 'name', 'code_iso2']);

        // Configuration GeoServer
        $geoserverConfig = [
            'url' => config('geoserver.url'),
            'workspace' => config('geoserver.workspace'),
            'wmsEnabled' => config('geoserver.services.wms.enabled', true),
        ];

        return view('public.map', compact(
            'gisLayers',
            'stations',
            'basins',
            'countries',
            'geoserverConfig'
        ));
    }

    public function stationsGeoJson()
    {
        $stations = Station::whereNotNull('latitude')
            ->whereNotNull('longitude')
            ->with(['country', 'basin'])
            ->get();

        $features = $stations->map(fn($s) => [
            'type' => 'Feature',
            'geometry' => [
                'type' => 'Point',
                'coordinates' => [$s->longitude, $s->latitude],
            ],
            'properties' => [
                'id' => $s->id,
                'name' => $s->name,
                'code' => $s->code,
                'type' => $s->type?->value ?? 'hydrometric',
                'country' => $s->country?->name,
                'basin' => $s->basin?->name,
                'altitude' => $s->altitude,
            ],
        ]);

        return response()->json([
            'type' => 'FeatureCollection',
            'features' => $features,
        ]);
    }
}
