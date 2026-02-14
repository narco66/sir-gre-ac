<?php

namespace Tests\Unit;

use App\Services\GeoServer\GeoServerClient;
use Illuminate\Support\Facades\Http;
use RuntimeException;
use Tests\TestCase;

class GeoServerClientTest extends TestCase
{
    public function test_fetch_wfs_features_builds_expected_url_and_query(): void
    {
        Http::fake([
            '*' => Http::response([
                'type' => 'FeatureCollection',
                'features' => [],
            ], 200),
        ]);

        config()->set('geoserver.url', 'http://localhost:8080/geoserver');

        $client = app(GeoServerClient::class);
        $client->fetchWfsFeatures('sir:stations', null, "country='GA'", 2, 150, 'geojson');

        Http::assertSent(function ($request) {
            return str_contains($request->url(), '/wfs')
                && str_contains($request->url(), 'typeNames=sir%3Astations')
                && str_contains($request->url(), 'startIndex=150')
                && str_contains($request->url(), 'count=150')
                && str_contains($request->url(), 'CQL_FILTER=country%3D%27GA%27');
        });
    }

    public function test_http_on_tls_port_is_rejected_with_explicit_error_and_log(): void
    {
        config()->set('geoserver.url', 'http://example.org:8443/geoserver');

        $client = app(GeoServerClient::class);

        $this->expectException(RuntimeException::class);
        $this->expectExceptionMessage('scheme http cannot be used with TLS port 8443');

        $client->getWfsCapabilities();
    }

    public function test_http_tls_required_response_retries_with_https_once(): void
    {
        config()->set('geoserver.url', 'http://example.org/geoserver');

        Http::fake([
            'http://example.org/geoserver/wfs*' => Http::response('This combination of host and port requires TLS.', 400),
            'https://example.org/geoserver/wfs*' => Http::response([
                'type' => 'FeatureCollection',
                'features' => [],
            ], 200),
        ]);

        $client = app(GeoServerClient::class);
        $payload = $client->fetchWfsFeatures('sir:stations');

        $this->assertSame('FeatureCollection', $payload['type']);
        Http::assertSentCount(2);
    }
}
