<?php

namespace App\Console\Commands;

use App\Models\Station;
use Illuminate\Console\Command;

class FixStationCoordinates extends Command
{
    protected $signature = 'sirgre:fix-station-coords {--limit=0 : Limit number of stations to process}';
    protected $description = 'Corrige automatiquement les stations dont latitude/longitude sont inversées.';

    public function handle(): int
    {
        $limit = (int) $this->option('limit');

        $query = Station::withCoordinates()->orderBy('id');
        if ($limit > 0) {
            $query->limit($limit);
        }

        $count = 0;
        $fixed = 0;

        $query->chunkById(200, function ($stations) use (&$count, &$fixed) {
            foreach ($stations as $station) {
                $count++;
                $lat = (float) $station->latitude;
                $lng = (float) $station->longitude;
                $swapped = (abs($lat) > 90 && abs($lng) <= 90) || (abs($lng) > 180 && abs($lat) <= 90);

                if (!$swapped) {
                    continue;
                }

                $meta = $station->metadata ?? [];
                $meta['coords_swapped_at'] = now()->toDateTimeString();
                $meta['coords_swapped_from'] = ['lat' => $lat, 'lng' => $lng];

                $station->update([
                    'latitude' => $lng,
                    'longitude' => $lat,
                    'metadata' => $meta,
                ]);

                $station->logCustomAudit('swap_coordinates', [
                    'before' => ['lat' => $lat, 'lng' => $lng],
                    'after' => ['lat' => (float) $station->latitude, 'lng' => (float) $station->longitude],
                ]);

                $fixed++;
                $this->line("Corrigée: {$station->code} ({$lat}, {$lng})");
            }
        });

        $this->info("Stations analysées: {$count}. Corrigées: {$fixed}.");

        return Command::SUCCESS;
    }
}
