<?php

namespace Tests\Unit;

use App\Services\GeoServer\GeoJsonFeatureParser;
use Tests\TestCase;

class GeoJsonFeatureParserTest extends TestCase
{
    public function test_parser_maps_geojson_feature_to_record_payload(): void
    {
        $parser = app(GeoJsonFeatureParser::class);

        $parsed = $parser->parse([
            'id' => 'stations.1001',
            'type' => 'Feature',
            'geometry' => [
                'type' => 'Point',
                'coordinates' => [9.123456, 0.234567],
            ],
            'properties' => [
                'name' => 'Station Libreville',
                'code' => 'ST-001',
                'updated_at' => '2026-02-14T10:15:00Z',
            ],
        ], 'updated_at');

        $this->assertSame('stations.1001', $parsed['external_id']);
        $this->assertSame('Station Libreville', $parsed['name']);
        $this->assertSame('ST-001', $parsed['code']);
        $this->assertSame('POINT(9.123456 0.234567)', $parsed['geometry_wkt']);
        $this->assertNotNull($parsed['feature_updated_at']);
    }
}
