<?php

namespace App\Services\GeoServer;

use Carbon\CarbonImmutable;

class GeoJsonFeatureParser
{
    /**
     * @return array<string,mixed>
     */
    public function parse(array $feature, ?string $incrementalField = null): array
    {
        $properties = is_array($feature['properties'] ?? null) ? $feature['properties'] : [];
        $geometry = is_array($feature['geometry'] ?? null) ? $feature['geometry'] : null;

        $featureId = $feature['id'] ?? $properties['id'] ?? $properties['code'] ?? null;

        return [
            'external_id' => $featureId ? (string) $featureId : null,
            'name' => $this->firstString($properties, ['name', 'nom', 'label', 'libelle']),
            'code' => $this->firstString($properties, ['code', 'station_code', 'id_code']),
            'feature_updated_at' => $this->resolveUpdatedAt($properties, $incrementalField),
            'properties_json' => $properties,
            'geometry_json' => $geometry,
            'geometry_wkt' => $geometry ? $this->toWkt($geometry) : null,
        ];
    }

    private function firstString(array $properties, array $candidates): ?string
    {
        foreach ($candidates as $key) {
            $value = $properties[$key] ?? null;
            if (is_scalar($value) && (string) $value !== '') {
                return (string) $value;
            }
        }

        return null;
    }

    private function resolveUpdatedAt(array $properties, ?string $incrementalField): ?CarbonImmutable
    {
        $candidates = array_filter([
            $incrementalField,
            'updated_at',
            'last_modified',
            'date_update',
            'timestamp',
        ]);

        foreach ($candidates as $candidate) {
            $value = $properties[$candidate] ?? null;
            if (!$value || !is_scalar($value)) {
                continue;
            }

            try {
                return CarbonImmutable::parse((string) $value);
            } catch (\Throwable) {
                continue;
            }
        }

        return null;
    }

    private function toWkt(array $geometry): ?string
    {
        $type = strtoupper((string) ($geometry['type'] ?? ''));
        $coordinates = $geometry['coordinates'] ?? null;

        if (!$type || $coordinates === null) {
            return null;
        }

        return match ($type) {
            'POINT' => 'POINT('.$this->coordPair($coordinates).')',
            'LINESTRING' => 'LINESTRING('.$this->coordList($coordinates).')',
            'POLYGON' => 'POLYGON('.$this->polygonRings($coordinates).')',
            'MULTIPOINT' => 'MULTIPOINT('.$this->multiPoint($coordinates).')',
            'MULTILINESTRING' => 'MULTILINESTRING('.$this->multiLine($coordinates).')',
            'MULTIPOLYGON' => 'MULTIPOLYGON('.$this->multiPolygon($coordinates).')',
            default => null,
        };
    }

    private function coordPair(array $coord): string
    {
        return $this->float($coord[0] ?? 0).' '.$this->float($coord[1] ?? 0);
    }

    private function coordList(array $coords): string
    {
        return collect($coords)
            ->map(fn ($coord) => $this->coordPair((array) $coord))
            ->implode(',');
    }

    private function polygonRings(array $rings): string
    {
        return collect($rings)
            ->map(fn ($ring) => '('.$this->coordList((array) $ring).')')
            ->implode(',');
    }

    private function multiPoint(array $coords): string
    {
        return collect($coords)
            ->map(fn ($coord) => '('.$this->coordPair((array) $coord).')')
            ->implode(',');
    }

    private function multiLine(array $lines): string
    {
        return collect($lines)
            ->map(fn ($line) => '('.$this->coordList((array) $line).')')
            ->implode(',');
    }

    private function multiPolygon(array $polygons): string
    {
        return collect($polygons)
            ->map(fn ($polygon) => '('.$this->polygonRings((array) $polygon).')')
            ->implode(',');
    }

    private function float(mixed $value): float
    {
        return round((float) $value, 8);
    }
}
