<?php

namespace App\Jobs;

use App\Models\GeoServerSource;
use App\Models\SyncRun;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;

class SyncCountryJob implements ShouldQueue
{
    use Dispatchable;
    use InteractsWithQueue;
    use Queueable;
    use SerializesModels;

    public int $tries = 1;

    public function __construct(
        public readonly string $countryCode,
        public readonly string $runId
    ) {
        $this->onQueue(config('geoserver.sync.queue', 'sync'));
    }

    public function handle(): void
    {
        $run = SyncRun::query()->findOrFail($this->runId);

        $sources = GeoServerSource::query()
            ->enabled()
            ->where('country_code', strtoupper($this->countryCode))
            ->orderBy('priority')
            ->orderBy('id')
            ->get();

        $run->update([
            'status' => SyncRun::STATUS_RUNNING,
            'started_at' => now(),
            'total_layers' => $sources->count(),
            'done_layers' => 0,
        ]);

        if ($sources->isEmpty()) {
            $run->update([
                'status' => SyncRun::STATUS_FAILED,
                'ended_at' => now(),
                'logs_json' => ['Aucune couche active configurée pour ce pays.'],
                'errors_count' => 1,
            ]);

            return;
        }

        foreach ($sources as $source) {
            SyncLayerJob::dispatch($run->id, $source->id)->onQueue(config('geoserver.sync.queue', 'sync'));
        }

        Log::channel('sync')->info('Country sync dispatched', [
            'run_id' => $run->id,
            'country_code' => $this->countryCode,
            'layers' => $sources->count(),
        ]);
    }
}
