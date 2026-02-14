<?php

namespace App\Services;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Queue;

class OGCService
{
    public function endpoints(): array
    {
        $baseUrl = rtrim((string) config('geoserver.url'), '/');
        $workspace = (string) config('geoserver.workspace');

        return [
            'wms' => [
                'enabled' => (bool) config('geoserver.services.wms.enabled', true),
                'version' => (string) config('geoserver.services.wms.version', '1.3.0'),
                'url' => "{$baseUrl}/{$workspace}/wms",
            ],
            'wfs' => [
                'enabled' => (bool) config('geoserver.services.wfs.enabled', true),
                'version' => (string) config('geoserver.services.wfs.version', '2.0.0'),
                'url' => "{$baseUrl}/{$workspace}/wfs",
            ],
            'wmts' => [
                'enabled' => (bool) config('geoserver.services.wmts.enabled', true),
                'version' => (string) config('geoserver.services.wmts.version', '1.0.0'),
                'url' => "{$baseUrl}/gwc/service/wmts",
            ],
            'wcs' => [
                'enabled' => (bool) config('geoserver.services.wcs.enabled', false),
                'version' => (string) config('geoserver.services.wcs.version', '2.0.1'),
                'url' => "{$baseUrl}/{$workspace}/wcs",
            ],
        ];
    }

    public function getCapabilities(string $service): array
    {
        $service = strtolower($service);
        $endpoints = $this->endpoints();

        if (!isset($endpoints[$service])) {
            return [
                'ok' => false,
                'error' => 'Service OGC non supporte',
                'service' => $service,
            ];
        }

        $endpoint = $endpoints[$service];
        if (!$endpoint['enabled']) {
            return [
                'ok' => false,
                'error' => 'Service desactive',
                'service' => $service,
                'url' => $endpoint['url'],
            ];
        }

        $url = $endpoint['url'];
        $query = [
            'service' => strtoupper($service),
            'request' => 'GetCapabilities',
            'version' => $endpoint['version'],
        ];

        try {
            $response = Http::timeout((int) config('geoserver.timeout.request', 30))
                ->get($url, $query);

            if (!$response->successful()) {
                return [
                    'ok' => false,
                    'service' => $service,
                    'url' => $url,
                    'status' => $response->status(),
                    'error' => 'Reponse non valide',
                ];
            }

            $content = $response->body();
            $layersCount = $this->extractLayersCount($content);

            return [
                'ok' => true,
                'service' => $service,
                'url' => $url,
                'status' => $response->status(),
                'content_type' => $response->header('Content-Type'),
                'layers_count' => $layersCount,
                'sample' => mb_substr(trim($content), 0, 600),
            ];
        } catch (\Throwable $e) {
            Log::warning("OGC GetCapabilities failed for {$service}: {$e->getMessage()}");

            return [
                'ok' => false,
                'service' => $service,
                'url' => $url,
                'error' => $e->getMessage(),
            ];
        }
    }

    public function healthcheck(): array
    {
        $services = ['wms', 'wfs', 'wmts'];
        $checks = [];
        $up = 0;

        foreach ($services as $service) {
            $result = $this->getCapabilities($service);
            $checks[$service] = $result;
            if ($result['ok'] ?? false) {
                $up++;
            }
        }

        return [
            'status' => $up >= 2 ? 'ok' : 'degraded',
            'services_up' => $up,
            'services_total' => count($services),
            'checks' => $checks,
        ];
    }

    public function systemHealthcheck(): array
    {
        $ogc = $this->healthcheck();
        $db = $this->databaseHealthcheck();
        $queue = $this->queueHealthcheck();

        $status = ($ogc['status'] === 'ok' && ($db['ok'] ?? false) && ($queue['ok'] ?? false))
            ? 'ok'
            : 'degraded';

        return [
            'status' => $status,
            'checked_at' => now()->toIso8601String(),
            'ogc' => $ogc,
            'database' => $db,
            'queue' => $queue,
        ];
    }

    private function databaseHealthcheck(): array
    {
        try {
            DB::select('select 1 as ok');

            return [
                'ok' => true,
                'connection' => config('database.default'),
            ];
        } catch (\Throwable $e) {
            Log::warning('Database healthcheck failed: '.$e->getMessage());

            return [
                'ok' => false,
                'connection' => config('database.default'),
                'error' => $e->getMessage(),
            ];
        }
    }

    private function queueHealthcheck(): array
    {
        $connection = (string) config('queue.default');

        if ($connection === 'sync') {
            return [
                'ok' => true,
                'connection' => $connection,
                'pending_jobs' => null,
            ];
        }

        try {
            $size = Queue::connection($connection)->size();

            return [
                'ok' => true,
                'connection' => $connection,
                'pending_jobs' => is_numeric($size) ? (int) $size : null,
            ];
        } catch (\Throwable $e) {
            Log::warning('Queue healthcheck failed: '.$e->getMessage());

            return [
                'ok' => false,
                'connection' => $connection,
                'error' => $e->getMessage(),
            ];
        }
    }

    private function extractLayersCount(string $xml): int
    {
        try {
            $parsed = @simplexml_load_string($xml);
            if ($parsed === false) {
                return 0;
            }

            $nodes = $parsed->xpath('//*[local-name()="Layer"]');
            return is_array($nodes) ? max(count($nodes) - 1, 0) : 0;
        } catch (\Throwable) {
            return 0;
        }
    }
}
