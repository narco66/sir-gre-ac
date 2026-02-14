<?php

namespace App\Jobs;

use App\Models\GeoServerSource;
use App\Models\SyncRun;
use App\Services\GeoServer\CountrySyncService;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\Middleware\RateLimited;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;

class SyncLayerJob implements ShouldQueue
{
    use Dispatchable;
    use InteractsWithQueue;
    use Queueable;
    use SerializesModels;

    public int $tries = 2;

    public function __construct(
        public readonly string $runId,
        public readonly int $sourceId
    ) {
        $this->onQueue(config('geoserver.sync.queue', 'sync'));
    }

    public function middleware(): array
    {
        return [
            new RateLimited('sync-geoserver'),
        ];
    }

    public function handle(CountrySyncService $syncService): void
    {
        $run = SyncRun::query()->findOrFail($this->runId);
        $source = GeoServerSource::query()->findOrFail($this->sourceId);

        $syncService->syncLayer($run, $source);

        Log::channel('sync')->info('Layer sync completed', [
            'run_id' => $run->id,
            'source_id' => $source->id,
            'layer' => $source->layer_name,
        ]);
    }
}
