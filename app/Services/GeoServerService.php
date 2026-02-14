<?php

namespace App\Services;

use App\Models\Dataset;
use App\Models\GisLayer;
use App\Models\GisStyle;
use Illuminate\Http\Client\PendingRequest;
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
        $this->baseUrl = rtrim((string) config('geoserver.url'), '/');
        $this->workspace = (string) config('geoserver.workspace');
        $this->datastore = (string) config('geoserver.datastore');
        $this->username = (string) config('geoserver.username');
        $this->password = (string) config('geoserver.password');
    }

    public function baseUrl(): string
    {
        return $this->baseUrl;
    }

    public function getWmsBaseUrl(?string $workspace = null): string
    {
        $workspace = $workspace ?: $this->workspace;

        return "{$this->baseUrl}/{$workspace}/wms";
    }

    public function getWmsTileUrl(string $layerName, ?string $style = null, array $query = []): string
    {
        $params = array_merge([
            'service' => 'WMS',
            'version' => '1.1.1',
            'request' => 'GetMap',
            'layers' => $layerName,
            'styles' => $style ?? '',
            'bbox' => '-180,-90,180,90',
            'width' => 1024,
            'height' => 512,
            'srs' => 'EPSG:4326',
            'format' => 'image/png',
            'transparent' => 'true',
        ], $query);

        return $this->getWmsBaseUrl($this->extractWorkspace($layerName)) . '?' . http_build_query($params);
    }

    public function getLegendUrl(string $layerName, ?string $style = null): string
    {
        $params = [
            'service' => 'WMS',
            'version' => '1.1.1',
            'request' => 'GetLegendGraphic',
            'format' => 'image/png',
            'layer' => $layerName,
        ];

        if (!empty($style)) {
            $params['style'] = $style;
        }

        return $this->getWmsBaseUrl($this->extractWorkspace($layerName)) . '?' . http_build_query($params);
    }

    public function getWmtsTileUrl(string $layerName, ?string $style = null): string
    {
        $params = [
            'SERVICE' => 'WMTS',
            'REQUEST' => 'GetTile',
            'VERSION' => '1.0.0',
            'LAYER' => $layerName,
            'STYLE' => $style ?? '',
            'FORMAT' => 'image/png',
            'TILEMATRIXSET' => 'EPSG:900913',
            'TILEMATRIX' => 'EPSG:900913:{z}',
            'TILEROW' => '{y}',
            'TILECOL' => '{x}',
        ];

        return "{$this->baseUrl}/gwc/service/wmts?" . http_build_query($params);
    }

    public function getCapabilitiesUrl(string $service = 'WMS', ?string $workspace = null): string
    {
        $service = strtoupper($service);
        $workspace = $workspace ?: $this->workspace;
        $endpoint = $service === 'WFS' ? 'wfs' : 'wms';

        return "{$this->baseUrl}/{$workspace}/{$endpoint}?" . http_build_query([
            'service' => $service,
            'request' => 'GetCapabilities',
        ]);
    }

    public function getWfsBaseUrl(?string $workspace = null): string
    {
        $workspace = $workspace ?: $this->workspace;

        return "{$this->baseUrl}/{$workspace}/wfs";
    }

    public function getWfsHits(string $layerName, ?string $cqlFilter = null, ?string $workspace = null): ?int
    {
        try {
            $request = $this->applySslOptions(
                Http::timeout((int) config('geoserver.timeout.request', 30))
            );
            if (!empty($this->username)) {
                $request = $request->withBasicAuth($this->username, $this->password);
            }

            $params = [
                'service' => 'WFS',
                'version' => '2.0.0',
                'request' => 'GetFeature',
                'typeNames' => $layerName,
                'resultType' => 'hits',
            ];

            if (!empty($cqlFilter)) {
                $params['CQL_FILTER'] = $cqlFilter;
            }

            $response = $request->get($this->getWfsBaseUrl($workspace), $params);

            if (!$response->successful()) {
                Log::warning("GeoServer WFS hits failed for {$layerName}: HTTP ".$response->status());
                return null;
            }

            $body = $response->body();
            if (preg_match('/numberMatched="(\d+)"/i', $body, $match) === 1) {
                return (int) $match[1];
            }

            if (preg_match('/numberOfFeatures="(\d+)"/i', $body, $match) === 1) {
                return (int) $match[1];
            }

            return null;
        } catch (\Throwable $e) {
            Log::warning("GeoServer WFS hits exception for {$layerName}: {$e->getMessage()}");
            return null;
        }
    }

    protected function client()
    {
        return $this->applySslOptions(
            Http::withBasicAuth($this->username, $this->password)
                ->timeout((int) config('geoserver.timeout.request', 30))
        );
    }

    public function checkConnection(): bool
    {
        try {
            $response = $this->client()->get("{$this->baseUrl}/rest/about/version");
            return $response->successful();
        } catch (\Throwable $e) {
            Log::warning("GeoServer connection check failed: {$e->getMessage()}");
            return false;
        }
    }

    public function ensureWorkspace(): bool
    {
        try {
            $response = $this->client()->get($this->workspaceUrl($this->workspace));

            if ($response->status() !== 404) {
                return $response->successful();
            }

            $createResponse = $this->client()
                ->asJson()
                ->post("{$this->baseUrl}/rest/workspaces", [
                    'workspace' => ['name' => $this->workspace],
                ]);

            return $createResponse->successful();
        } catch (\Throwable $e) {
            Log::error("GeoServer workspace ensure failed: {$e->getMessage()}");
            return false;
        }
    }

    public function ensureDatastore(): bool
    {
        try {
            $response = $this->client()->get($this->datastoreUrl($this->workspace, $this->datastore));

            if ($response->status() !== 404) {
                return $response->successful();
            }

            $postgisConfig = config('geoserver.postgis');

            $createResponse = $this->client()
                ->asJson()
                ->post("{$this->baseUrl}/rest/workspaces/{$this->workspace}/datastores", [
                    'dataStore' => [
                        'name' => $this->datastore,
                        'type' => 'PostGIS',
                        'enabled' => true,
                        'connectionParameters' => [
                            'entry' => [
                                ['@key' => 'host', '$' => $postgisConfig['host'] ?? '127.0.0.1'],
                                ['@key' => 'port', '$' => (string) ($postgisConfig['port'] ?? '5432')],
                                ['@key' => 'database', '$' => $postgisConfig['database'] ?? 'sir_gre_ac'],
                                ['@key' => 'schema', '$' => $postgisConfig['schema'] ?? 'public'],
                                ['@key' => 'user', '$' => $postgisConfig['user'] ?? 'postgres'],
                                ['@key' => 'passwd', '$' => $postgisConfig['password'] ?? ''],
                                ['@key' => 'dbtype', '$' => 'postgis'],
                                ['@key' => 'Expose primary keys', '$' => 'true'],
                                ['@key' => 'validate connections', '$' => 'true'],
                            ],
                        ],
                    ],
                ]);

            return $createResponse->successful();
        } catch (\Throwable $e) {
            Log::error("GeoServer datastore ensure failed: {$e->getMessage()}");
            return false;
        }
    }

    public function ensureStyle(GisStyle $style): bool
    {
        if (trim((string) $style->sld_content) === '') {
            return false;
        }

        $styleName = $style->code;

        try {
            $styleExists = $this->client()
                ->get($this->styleUrl($this->workspace, $styleName))
                ->status() !== 404;

            if (!$styleExists) {
                $createResponse = $this->client()
                    ->asJson()
                    ->post("{$this->baseUrl}/rest/workspaces/{$this->workspace}/styles", [
                        'style' => [
                            'name' => $styleName,
                            'filename' => "{$styleName}.sld",
                        ],
                    ]);

                if (!$createResponse->successful()) {
                    Log::warning("GeoServer style create failed for {$styleName}: {$createResponse->status()}");
                    return false;
                }
            }

            $uploadResponse = $this->client()
                ->withHeaders(['Content-Type' => 'application/vnd.ogc.sld+xml'])
                ->put("{$this->baseUrl}/rest/workspaces/{$this->workspace}/styles/{$styleName}", $style->sld_content);

            return $uploadResponse->successful();
        } catch (\Throwable $e) {
            Log::error("GeoServer ensureStyle failed for {$styleName}: {$e->getMessage()}");
            return false;
        }
    }

    public function publishLayer(GisLayer $layer): bool
    {
        if (!$this->ensureWorkspace() || !$this->ensureDatastore()) {
            return false;
        }

        $workspace = $layer->geoserver_workspace ?: $this->workspace;
        $store = $layer->geoserver_store ?: $this->datastore;
        $layerName = $layer->geoserver_layer_name ?: $layer->code;
        $nativeName = $layer->source_table ?: $layerName;

        try {
            $featureTypeUrl = $this->featureTypeUrl($workspace, $store, $layerName);
            $featureTypeResponse = $this->client()->get($featureTypeUrl);

            $payload = [
                'featureType' => [
                    'name' => $layerName,
                    'nativeName' => $nativeName,
                    'title' => $layer->name,
                    'abstract' => $layer->description,
                    'srs' => 'EPSG:' . ((int) ($layer->srid ?: 4326)),
                    'enabled' => $layer->isActive(),
                ],
            ];

            if ($featureTypeResponse->status() === 404) {
                $publishResponse = $this->client()
                    ->asJson()
                    ->post("{$this->baseUrl}/rest/workspaces/{$workspace}/datastores/{$store}/featuretypes", $payload);

                if (!$publishResponse->successful()) {
                    Log::warning("GeoServer publish layer failed for {$layerName}: {$publishResponse->status()}");
                    return false;
                }
            } elseif ($featureTypeResponse->successful()) {
                $updateResponse = $this->client()
                    ->asJson()
                    ->put($featureTypeUrl, $payload);

                if (!$updateResponse->successful()) {
                    Log::warning("GeoServer update layer failed for {$layerName}: {$updateResponse->status()}");
                    return false;
                }
            } else {
                return false;
            }

            $styleName = $this->resolveStyleName($layer);
            if ($styleName) {
                $this->applyStyle($workspace, $layerName, $styleName);
            }

            $layer->forceFill(['last_synced_at' => now()])->save();
            return true;
        } catch (\Throwable $e) {
            Log::error("GeoServer publishLayer failed for {$layerName}: {$e->getMessage()}");
            return false;
        }
    }

    public function publishDatasetLayers(Dataset $dataset): array
    {
        $dataset->loadMissing(['gisLayers.styles']);
        $layers = $dataset->gisLayers->where('status', 'active')->values();

        $report = [
            'dataset_id' => $dataset->id,
            'published' => 0,
            'failed' => 0,
            'errors' => [],
        ];

        if ($layers->isEmpty()) {
            return $report;
        }

        $this->provisionActiveStyles();

        foreach ($layers as $layer) {
            if ($this->publishLayer($layer)) {
                $report['published']++;
                continue;
            }

            $report['failed']++;
            $report['errors'][] = [
                'layer_id' => $layer->id,
                'layer' => $layer->full_layer_name,
                'message' => 'Publication GeoServer échouée',
            ];
        }

        return $report;
    }

    public function provisionActiveStyles(): array
    {
        $styles = GisStyle::query()->where('is_active', true)->get();
        $report = ['provisioned' => 0, 'failed' => 0];

        foreach ($styles as $style) {
            if ($this->ensureStyle($style)) {
                $report['provisioned']++;
            } else {
                $report['failed']++;
            }
        }

        return $report;
    }

    public function applyStyle(string $workspace, string $layerName, string $styleName): bool
    {
        try {
            $response = $this->client()
                ->asJson()
                ->put("{$this->baseUrl}/rest/layers/{$workspace}:{$layerName}", [
                    'layer' => [
                        'defaultStyle' => [
                            'name' => $styleName,
                            'workspace' => $workspace,
                        ],
                    ],
                ]);

            return $response->successful();
        } catch (\Throwable $e) {
            Log::warning("GeoServer applyStyle failed for {$workspace}:{$layerName}: {$e->getMessage()}");
            return false;
        }
    }

    public function deleteLayer(string $layerName, ?string $workspace = null, ?string $store = null): bool
    {
        $workspace = $workspace ?: $this->workspace;
        $store = $store ?: $this->datastore;

        try {
            $layerResponse = $this->client()
                ->delete("{$this->baseUrl}/rest/layers/{$workspace}:{$layerName}?recurse=true");

            $featureTypeResponse = $this->client()
                ->delete("{$this->baseUrl}/rest/workspaces/{$workspace}/datastores/{$store}/featuretypes/{$layerName}?recurse=true");

            return in_array($layerResponse->status(), [200, 202, 404], true)
                && in_array($featureTypeResponse->status(), [200, 202, 404], true);
        } catch (\Throwable $e) {
            Log::error("GeoServer deleteLayer failed for {$workspace}:{$layerName}: {$e->getMessage()}");
            return false;
        }
    }

    public function getLayerInfo(string $layerName): ?array
    {
        try {
            $response = $this->client()->get("{$this->baseUrl}/rest/layers/{$this->workspace}:{$layerName}.json");
            return $response->successful() ? $response->json('layer') : null;
        } catch (\Throwable $e) {
            Log::warning("GeoServer getLayerInfo failed for {$layerName}: {$e->getMessage()}");
            return null;
        }
    }

    public function getWmsCapabilities(): ?string
    {
        try {
            $response = $this->client()->get("{$this->baseUrl}/{$this->workspace}/wms", [
                'service' => 'WMS',
                'version' => config('geoserver.services.wms.version', '1.3.0'),
                'request' => 'GetCapabilities',
            ]);

            return $response->successful() ? $response->body() : null;
        } catch (\Throwable $e) {
            Log::warning("GeoServer WMS capabilities failed: {$e->getMessage()}");
            return null;
        }
    }

    public function getWfsCapabilities(): ?string
    {
        try {
            $response = $this->client()->get("{$this->baseUrl}/{$this->workspace}/wfs", [
                'service' => 'WFS',
                'version' => config('geoserver.services.wfs.version', '2.0.0'),
                'request' => 'GetCapabilities',
            ]);

            return $response->successful() ? $response->body() : null;
        } catch (\Throwable $e) {
            Log::warning("GeoServer WFS capabilities failed: {$e->getMessage()}");
            return null;
        }
    }

    public function getLayerPreviewUrl(GisLayer $layer): string
    {
        $workspace = $layer->geoserver_workspace ?: $this->workspace;

        return "{$this->baseUrl}/{$workspace}/wms?" . http_build_query([
            'service' => 'WMS',
            'version' => '1.1.1',
            'request' => 'GetMap',
            'layers' => "{$workspace}:" . ($layer->geoserver_layer_name ?: $layer->code),
            'bbox' => '-180,-90,180,90',
            'width' => 768,
            'height' => 384,
            'srs' => 'EPSG:4326',
            'format' => 'image/png',
            'transparent' => 'true',
        ]);
    }

    private function resolveStyleName(GisLayer $layer): ?string
    {
        $styleName = $layer->style_name;
        if (!empty($styleName)) {
            return $styleName;
        }

        $defaultStyle = $layer->styles()->wherePivot('is_default', true)->first();
        if ($defaultStyle) {
            $this->ensureStyle($defaultStyle);
            return $defaultStyle->code;
        }

        return null;
    }

    private function workspaceUrl(string $workspace): string
    {
        return "{$this->baseUrl}/rest/workspaces/{$workspace}";
    }

    private function datastoreUrl(string $workspace, string $datastore): string
    {
        return "{$this->baseUrl}/rest/workspaces/{$workspace}/datastores/{$datastore}";
    }

    private function featureTypeUrl(string $workspace, string $store, string $layerName): string
    {
        return "{$this->baseUrl}/rest/workspaces/{$workspace}/datastores/{$store}/featuretypes/{$layerName}";
    }

    private function styleUrl(string $workspace, string $styleName): string
    {
        return "{$this->baseUrl}/rest/workspaces/{$workspace}/styles/{$styleName}";
    }

    private function extractWorkspace(string $layerName): ?string
    {
        if (str_contains($layerName, ':')) {
            return explode(':', $layerName, 2)[0];
        }

        return null;
    }

    private function applySslOptions(PendingRequest $request): PendingRequest
    {
        $verifySsl = (bool) config('geoserver.ssl.verify', true);
        $caBundle = (string) config('geoserver.ssl.ca_bundle', '');

        if (!$verifySsl) {
            return $request->withoutVerifying();
        }

        if ($caBundle !== '') {
            return $request->withOptions(['verify' => $caBundle]);
        }

        return $request;
    }
}
