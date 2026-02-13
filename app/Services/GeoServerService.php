<?php

namespace App\Services;

use App\Models\GisLayer;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class GeoServerService
{
    protected string $baseUrl;
    protected string $workspace;
    protected string $datastore;
    protected string $username;
    protected string $password;

    public function __construct()
    {
        $this->baseUrl = rtrim(config('geoserver.url'), '/');
        $this->workspace = config('geoserver.workspace');
        $this->datastore = config('geoserver.datastore');
        $this->username = config('geoserver.username');
        $this->password = config('geoserver.password');
    }

    protected function client()
    {
        return Http::withBasicAuth($this->username, $this->password)
            ->acceptJson()
            ->timeout(30);
    }

    public function checkConnection(): bool
    {
        try {
            $response = $this->client()
                ->get("{$this->baseUrl}/rest/about/version");

            return $response->successful();
        } catch (\Exception $e) {
            Log::error("GeoServer connection check failed: {$e->getMessage()}");
            return false;
        }
    }

    public function ensureWorkspace(): bool
    {
        try {
            $response = $this->client()
                ->get("{$this->baseUrl}/rest/workspaces/{$this->workspace}");

            if ($response->status() === 404) {
                // Créer le workspace
                $createResponse = $this->client()
                    ->withHeaders(['Content-Type' => 'application/json'])
                    ->post("{$this->baseUrl}/rest/workspaces", [
                        'workspace' => [
                            'name' => $this->workspace,
                        ],
                    ]);

                return $createResponse->successful();
            }

            return $response->successful();
        } catch (\Exception $e) {
            Log::error("GeoServer workspace check failed: {$e->getMessage()}");
            return false;
        }
    }

    public function ensureDatastore(): bool
    {
        try {
            $response = $this->client()
                ->get("{$this->baseUrl}/rest/workspaces/{$this->workspace}/datastores/{$this->datastore}");

            if ($response->status() === 404) {
                // Créer le datastore PostGIS
                $createResponse = $this->client()
                    ->withHeaders(['Content-Type' => 'application/json'])
                    ->post("{$this->baseUrl}/rest/workspaces/{$this->workspace}/datastores", [
                        'dataStore' => [
                            'name' => $this->datastore,
                            'type' => 'PostGIS',
                            'enabled' => true,
                            'connectionParameters' => [
                                'entry' => [
                                    ['@key' => 'host', '$' => config('database.connections.pgsql.host')],
                                    ['@key' => 'port', '$' => config('database.connections.pgsql.port')],
                                    ['@key' => 'database', '$' => config('database.connections.pgsql.database')],
                                    ['@key' => 'user', '$' => config('database.connections.pgsql.username')],
                                    ['@key' => 'passwd', '$' => config('database.connections.pgsql.password')],
                                    ['@key' => 'dbtype', '$' => 'postgis'],
                                    ['@key' => 'schema', '$' => 'public'],
                                ],
                            ],
                        ],
                    ]);

                return $createResponse->successful();
            }

            return $response->successful();
        } catch (\Exception $e) {
            Log::error("GeoServer datastore check failed: {$e->getMessage()}");
            return false;
        }
    }

    public function publishLayer(GisLayer $layer): bool
    {
        try {
            // Vérifier workspace et datastore
            $this->ensureWorkspace();
            $this->ensureDatastore();

            // Créer la couche
            $response = $this->client()
                ->withHeaders(['Content-Type' => 'application/json'])
                ->post("{$this->baseUrl}/rest/workspaces/{$this->workspace}/datastores/{$this->datastore}/featuretypes", [
                    'featureType' => [
                        'name' => $layer->layer_name,
                        'nativeName' => $layer->table_name ?? $layer->layer_name,
                        'title' => $layer->name,
                        'abstract' => $layer->description,
                        'srs' => 'EPSG:' . ($layer->srid ?? 4326),
                        'enabled' => $layer->is_active,
                    ],
                ]);

            if ($response->successful()) {
                // Appliquer le style si défini
                if ($layer->style_name) {
                    $this->applyStyle($layer->layer_name, $layer->style_name);
                }

                return true;
            }

            Log::error("GeoServer layer publish failed: " . $response->body());
            return false;
        } catch (\Exception $e) {
            Log::error("GeoServer layer publish failed: {$e->getMessage()}");
            throw $e;
        }
    }

    public function deleteLayer(string $layerName): bool
    {
        try {
            $response = $this->client()
                ->delete("{$this->baseUrl}/rest/workspaces/{$this->workspace}/layers/{$layerName}?recurse=true");

            return $response->successful() || $response->status() === 404;
        } catch (\Exception $e) {
            Log::error("GeoServer layer delete failed: {$e->getMessage()}");
            return false;
        }
    }

    public function getLayerInfo(string $layerName): ?array
    {
        try {
            $response = $this->client()
                ->get("{$this->baseUrl}/rest/workspaces/{$this->workspace}/layers/{$layerName}");

            if ($response->successful()) {
                return $response->json('layer');
            }

            return null;
        } catch (\Exception $e) {
            Log::error("GeoServer layer info failed: {$e->getMessage()}");
            return null;
        }
    }

    public function applyStyle(string $layerName, string $styleName): bool
    {
        try {
            $response = $this->client()
                ->withHeaders(['Content-Type' => 'application/json'])
                ->put("{$this->baseUrl}/rest/workspaces/{$this->workspace}/layers/{$layerName}", [
                    'layer' => [
                        'defaultStyle' => [
                            'name' => $styleName,
                        ],
                    ],
                ]);

            return $response->successful();
        } catch (\Exception $e) {
            Log::error("GeoServer style apply failed: {$e->getMessage()}");
            return false;
        }
    }

    public function getWmsCapabilities(): ?string
    {
        try {
            $response = $this->client()
                ->get("{$this->baseUrl}/{$this->workspace}/wms?service=WMS&version=1.1.1&request=GetCapabilities");

            return $response->successful() ? $response->body() : null;
        } catch (\Exception $e) {
            Log::error("GeoServer WMS capabilities failed: {$e->getMessage()}");
            return null;
        }
    }

    public function getWfsCapabilities(): ?string
    {
        try {
            $response = $this->client()
                ->get("{$this->baseUrl}/{$this->workspace}/wfs?service=WFS&version=2.0.0&request=GetCapabilities");

            return $response->successful() ? $response->body() : null;
        } catch (\Exception $e) {
            Log::error("GeoServer WFS capabilities failed: {$e->getMessage()}");
            return null;
        }
    }

    public function getLayerPreviewUrl(GisLayer $layer): string
    {
        return "{$this->baseUrl}/{$this->workspace}/wms?" . http_build_query([
            'service' => 'WMS',
            'version' => '1.1.1',
            'request' => 'GetMap',
            'layers' => "{$this->workspace}:{$layer->layer_name}",
            'bbox' => '-180,-90,180,90',
            'width' => 768,
            'height' => 384,
            'srs' => 'EPSG:4326',
            'format' => 'image/png',
        ]);
    }
}
