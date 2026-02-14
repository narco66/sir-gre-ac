<?php

namespace App\Services\GeoServer;

use App\Models\GeoServerFeature;
use App\Models\GeoServerSource;
use App\Models\SyncCursor;
use App\Models\SyncRun;
use App\Models\SyncRunItem;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class CountrySyncService
{
    public function __construct(
        private readonly GeoServerClient $client,
        private readonly GeoJsonFeatureParser $parser
    ) {
    }

    public function syncLayer(SyncRun $run, GeoServerSource $source): SyncRunItem
    {
        $item = SyncRunItem::firstOrCreate(
            [
                'sync_run_id' => $run->id,
                'geoserver_source_id' => $source->id,
            ],
            [
                'status' => SyncRun::STATUS_PENDING,
            ]
        );

        $item->update([
            'status' => SyncRun::STATUS_RUNNING,
            'started_at' => now(),
            'errors_json' => null,
        ]);

        $cursor = SyncCursor::firstOrCreate(
            [
                'country_code' => $run->country_code,
                'geoserver_source_id' => $source->id,
            ],
            [
                'last_sync_at' => null,
                'last_cursor' => null,
            ]
        );

        $syncResult = [
            'fetched' => 0,
            'inserted' => 0,
            'updated' => 0,
            'skipped' => 0,
            'deleted' => 0,
            'errors' => [],
        ];

        try {
            DB::transaction(function () use (&$syncResult, $run, $source, $cursor) {
                if ($source->strategy === 'FULL_REFRESH') {
                    $syncResult['deleted'] = GeoServerFeature::query()
                        ->where('country_code', $run->country_code)
                        ->where('layer_name', $source->layer_name)
                        ->whereNull('deleted_at')
                        ->update(['deleted_at' => now()]);
                }

                $filter = $this->buildIncrementalFilter($source, $cursor);
                $pageSize = max(1, $source->page_size ?: (int) config('geoserver.sync.default_page_size', 500));
                $maxPages = (int) config('geoserver.sync.max_pages', 10000);

                for ($page = 1; $page <= $maxPages; $page++) {
                    $payload = $this->client->fetchWfsFeatures(
                        $source->qualifiedLayerName(),
                        null,
                        $filter,
                        $page,
                        $pageSize,
                        $source->output_format
                    );

                    $features = Arr::wrap($payload['features'] ?? []);
                    if (count($features) === 0) {
                        break;
                    }

                    foreach ($features as $feature) {
                        $parsed = $this->parser->parse((array) $feature, $source->incremental_field);
                        if (empty($parsed['external_id'])) {
                            $syncResult['skipped']++;
                            continue;
                        }

                        $syncResult['fetched']++;

                        $existing = GeoServerFeature::withTrashed()
                            ->where('country_code', $run->country_code)
                            ->where('layer_name', $source->layer_name)
                            ->where('external_id', $parsed['external_id'])
                            ->first();

                        $payloadDb = [
                            'country_code' => $run->country_code,
                            'geoserver_source_id' => $source->id,
                            'layer_name' => $source->layer_name,
                            'external_id' => $parsed['external_id'],
                            'properties_json' => $parsed['properties_json'],
                            'name' => $parsed['name'],
                            'code' => $parsed['code'],
                            'feature_updated_at' => $parsed['feature_updated_at'],
                            'geometry_json' => $parsed['geometry_json'],
                            'geometry_wkt' => $parsed['geometry_wkt'],
                            'deleted_at' => null,
                        ];

                        if ($existing) {
                            $existing->fill($payloadDb)->save();
                            $syncResult['updated']++;
                        } else {
                            GeoServerFeature::query()->create($payloadDb);
                            $syncResult['inserted']++;
                        }

                        $this->updateGeometryColumnIfPostgis($payloadDb['country_code'], $payloadDb['layer_name'], $payloadDb['external_id'], $payloadDb['geometry_wkt'], $source->srid);
                    }

                    if (count($features) < $pageSize) {
                        break;
                    }
                }
            });

            $cursor->update([
                'last_sync_at' => now(),
                'last_cursor' => now()->toIso8601String(),
            ]);

            $item->update([
                'status' => SyncRun::STATUS_SUCCESS,
                'ended_at' => now(),
                'fetched' => $syncResult['fetched'],
                'inserted' => $syncResult['inserted'],
                'updated' => $syncResult['updated'],
                'skipped' => $syncResult['skipped'],
                'deleted' => $syncResult['deleted'],
                'errors_json' => null,
            ]);
        } catch (\Throwable $exception) {
            $syncResult['errors'][] = $exception->getMessage();

            $item->update([
                'status' => SyncRun::STATUS_FAILED,
                'ended_at' => now(),
                'fetched' => $syncResult['fetched'],
                'inserted' => $syncResult['inserted'],
                'updated' => $syncResult['updated'],
                'skipped' => $syncResult['skipped'],
                'deleted' => $syncResult['deleted'],
                'errors_json' => $syncResult['errors'],
            ]);

            Log::channel('sync')->error('Layer sync failed', [
                'run_id' => $run->id,
                'source_id' => $source->id,
                'layer' => $source->layer_name,
                'error' => $exception->getMessage(),
            ]);
        }

        $this->refreshRunCounters($run->fresh());

        return $item->fresh();
    }

    private function refreshRunCounters(SyncRun $run): void
    {
        $items = $run->items()->get();

        $doneLayers = $items->whereIn('status', [SyncRun::STATUS_SUCCESS, SyncRun::STATUS_FAILED])->count();
        $failedLayers = $items->where('status', SyncRun::STATUS_FAILED)->count();

        $status = SyncRun::STATUS_RUNNING;
        if ($doneLayers >= $run->total_layers && $run->total_layers > 0) {
            if ($failedLayers === 0) {
                $status = SyncRun::STATUS_SUCCESS;
            } elseif ($failedLayers === $run->total_layers) {
                $status = SyncRun::STATUS_FAILED;
            } else {
                $status = SyncRun::STATUS_PARTIAL;
            }
        }

        $run->update([
            'done_layers' => $doneLayers,
            'total_features' => (int) $items->sum('fetched'),
            'inserted' => (int) $items->sum('inserted'),
            'updated' => (int) $items->sum('updated'),
            'skipped' => (int) $items->sum('skipped'),
            'deleted' => (int) $items->sum('deleted'),
            'errors_count' => $failedLayers,
            'status' => $status,
            'ended_at' => in_array($status, [SyncRun::STATUS_SUCCESS, SyncRun::STATUS_FAILED, SyncRun::STATUS_PARTIAL], true)
                ? now()
                : null,
        ]);
    }

    private function buildIncrementalFilter(GeoServerSource $source, SyncCursor $cursor): ?string
    {
        if ($source->strategy !== 'INCREMENTAL' || empty($source->incremental_field)) {
            return null;
        }

        $last = $cursor->last_sync_at;
        if (!$last) {
            return null;
        }

        return sprintf("%s > '%s'", $source->incremental_field, $last->format('Y-m-d\\TH:i:s'));
    }

    private function updateGeometryColumnIfPostgis(string $countryCode, string $layerName, string $externalId, ?string $wkt, int $srid): void
    {
        if (!$wkt || DB::getDriverName() !== 'pgsql') {
            return;
        }

        DB::statement(
            'UPDATE geoserver_features SET geom = ST_SetSRID(ST_GeomFromText(?, ?), ?) WHERE country_code = ? AND layer_name = ? AND external_id = ?',
            [$wkt, $srid, $srid, $countryCode, $layerName, $externalId]
        );
    }
}
