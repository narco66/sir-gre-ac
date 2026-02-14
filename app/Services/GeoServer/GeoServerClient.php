<?php

namespace App\Services\GeoServer;

use Illuminate\Http\Client\PendingRequest;
use Illuminate\Http\Client\Response;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use RuntimeException;

class GeoServerClient
{
    public function getWmsCapabilities(?string $workspace = null): array
    {
        $params = [
            'service' => 'WMS',
            'request' => 'GetCapabilities',
            'version' => config('geoserver.services.wms.version', '1.3.0'),
        ];

        $path = $workspace
            ? sprintf('/%s/wms', trim($workspace))
            : '/wms';

        $response = $this->getWithTlsFallback($path, $params);

        return [
            'ok' => $response->successful(),
            'status' => $response->status(),
            'body' => $response->body(),
        ];
    }

    public function getWfsCapabilities(?string $workspace = null): array
    {
        $params = [
            'service' => 'WFS',
            'request' => 'GetCapabilities',
            'version' => config('geoserver.services.wfs.version', '2.0.0'),
        ];

        $path = $workspace
            ? sprintf('/%s/wfs', trim($workspace))
            : '/wfs';

        $response = $this->getWithTlsFallback($path, $params);

        return [
            'ok' => $response->successful(),
            'status' => $response->status(),
            'body' => $response->body(),
        ];
    }

    public function fetchWfsFeatures(
        string $layerQualifiedName,
        ?array $bbox = null,
        ?string $filterCql = null,
        int $page = 1,
        int $pageSize = 500,
        string $output = 'geojson'
    ): array {
        $page = max(1, $page);
        $pageSize = max(1, $pageSize);

        $params = [
            'service' => 'WFS',
            'version' => config('geoserver.services.wfs.version', '2.0.0'),
            'request' => 'GetFeature',
            'typeNames' => $layerQualifiedName,
            'outputFormat' => $output === 'geojson' ? 'application/json' : $output,
            'startIndex' => ($page - 1) * $pageSize,
            'count' => $pageSize,
        ];

        if ($bbox && count($bbox) === 4) {
            $params['bbox'] = implode(',', $bbox).',EPSG:4326';
        }

        if ($filterCql) {
            $params['CQL_FILTER'] = $filterCql;
        }

        $response = $this->getWithTlsFallback('/wfs', $params);

        if (!$response->successful()) {
            throw new RuntimeException('GeoServer WFS request failed with status '.$response->status());
        }

        $json = $response->json();

        if (!is_array($json)) {
            throw new RuntimeException('Invalid GeoServer WFS response format');
        }

        return $json;
    }

    public function listLayersViaRest(?string $workspace = null): array
    {
        $path = $workspace
            ? sprintf('/rest/workspaces/%s/layers.json', trim($workspace))
            : '/rest/layers.json';

        $response = $this->getWithTlsFallback($path, [], true);

        if (!$response->successful()) {
            return [];
        }

        return Arr::wrap(data_get($response->json(), 'layers.layer', []));
    }

    private function http(): PendingRequest
    {
        $baseUrl = rtrim((string) config('geoserver.url'), '/');
        $this->assertNoHttpOnTlsPort($baseUrl);

        return $this->httpForBaseUrl($baseUrl);
    }

    private function httpForBaseUrl(string $baseUrl): PendingRequest
    {
        $request = Http::baseUrl(rtrim($baseUrl, '/'))
            ->withBasicAuth((string) config('geoserver.username'), (string) config('geoserver.password'))
            ->connectTimeout((int) config('geoserver.timeout.connect', 10))
            ->timeout((int) config('geoserver.timeout.request', 30))
            ->retry(
                (int) config('geoserver.sync.retry_times', 3),
                (int) config('geoserver.sync.retry_sleep_ms', 300),
                function (\Exception $exception): bool {
                    return $exception instanceof ConnectionException;
                },
                false
            );

        $verifySsl = (bool) config('geoserver.ssl.verify', true);
        $caBundle = (string) config('geoserver.ssl.ca_bundle', '');

        if (!$verifySsl) {
            $request = $request->withoutVerifying();
        } elseif ($caBundle !== '') {
            $request = $request->withOptions(['verify' => $caBundle]);
        }

        return $request;
    }

    private function getWithTlsFallback(string $path, array $params = [], bool $acceptJson = false): Response
    {
        $baseUrl = rtrim((string) config('geoserver.url'), '/');
        $this->assertNoHttpOnTlsPort($baseUrl);

        $request = $this->httpForBaseUrl($baseUrl);
        if ($acceptJson) {
            $request = $request->acceptJson();
        }

        $response = $request->get($path, $params);

        if ($this->requiresTlsFallback($baseUrl, $response)) {
            $httpsBaseUrl = preg_replace('/^http:\/\//i', 'https://', $baseUrl);

            $context = [
                'base_url' => $baseUrl,
                'retry_base_url' => $httpsBaseUrl,
                'path' => $path,
            ];

            if (config('logging.channels.sync')) {
                Log::channel('sync')->warning('GeoServer returned TLS-required error over HTTP; retrying with HTTPS.', $context);
            } else {
                Log::warning('GeoServer returned TLS-required error over HTTP; retrying with HTTPS.', $context);
            }

            $retryRequest = $this->httpForBaseUrl((string) $httpsBaseUrl);
            if ($acceptJson) {
                $retryRequest = $retryRequest->acceptJson();
            }

            return $retryRequest->get($path, $params);
        }

        return $response;
    }

    private function requiresTlsFallback(string $baseUrl, Response $response): bool
    {
        return str_starts_with(strtolower($baseUrl), 'http://')
            && $response->status() === 400
            && str_contains(strtolower($response->body()), 'requires tls');
    }

    private function assertNoHttpOnTlsPort(string $baseUrl): void
    {
        $parts = parse_url($baseUrl);

        if (!is_array($parts)) {
            return;
        }

        $scheme = strtolower((string) ($parts['scheme'] ?? ''));
        $port = (int) ($parts['port'] ?? 0);

        if ($scheme === 'http' && in_array($port, [443, 8443], true)) {
            $message = sprintf(
                'Invalid GeoServer URL "%s": scheme http cannot be used with TLS port %d. Configure GEOSERVER_BASE_URL with https://.',
                $baseUrl,
                $port
            );

            $context = [
                'config_key' => 'geoserver.url',
                'base_url' => $baseUrl,
                'detected_scheme' => $scheme,
                'detected_port' => $port,
            ];

            if (config('logging.channels.sync')) {
                Log::channel('sync')->error($message, $context);
            } else {
                Log::error($message, $context);
            }

            throw new RuntimeException($message);
        }
    }
}
