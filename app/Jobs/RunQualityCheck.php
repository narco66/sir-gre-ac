<?php

namespace App\Jobs;

use App\Models\Dataset;
use App\Services\QualityCheckService;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;

class RunQualityCheck implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public int $tries = 2;
    public int $timeout = 1800; // 30 minutes

    public function __construct(
        public Dataset $dataset
    ) {}

    public function handle(QualityCheckService $qualityService): void
    {
        Log::info("Starting quality check for dataset {$this->dataset->id}");

        try {
            $results = $qualityService->checkDataset($this->dataset);

            Log::info("Quality check completed for dataset {$this->dataset->id}", [
                'score' => $results['score'],
                'checks_run' => $results['checks_run'],
                'checks_passed' => $results['checks_passed'],
                'issues_found' => count($results['issues']),
            ]);

        } catch (\Exception $e) {
            Log::error("Quality check failed for dataset {$this->dataset->id}: {$e->getMessage()}");
            throw $e;
        }
    }
}
