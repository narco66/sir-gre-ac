<?php

namespace App\Console\Commands;

use App\Jobs\SyncCountryJob;
use App\Models\Country;
use App\Models\SyncRun;
use Illuminate\Console\Command;

class SyncCountryCommand extends Command
{
    protected $signature = 'sync:country {country : Code ISO2 du pays, ex: GA} {--run-id= : UUID run existant à réutiliser}';

    protected $description = 'Lance une synchronisation GeoServer asynchrone pour un pays.';

    public function handle(): int
    {
        $countryCode = strtoupper((string) $this->argument('country'));

        $country = Country::query()->where('code_iso2', $countryCode)->first();
        if (!$country) {
            $this->error('Pays introuvable: '.$countryCode);
            return self::FAILURE;
        }

        $running = SyncRun::query()
            ->where('country_code', $countryCode)
            ->where('status', SyncRun::STATUS_RUNNING)
            ->exists();

        if ($running) {
            $this->warn('Une synchronisation est déjà en cours pour '.$countryCode);
            return self::INVALID;
        }

        $run = SyncRun::query()->create([
            'id' => $this->option('run-id') ?: (string) str()->uuid(),
            'country_code' => $countryCode,
            'status' => SyncRun::STATUS_PENDING,
            'requested_by' => null,
            'logs_json' => ['Commande artisan sync:country'],
        ]);

        SyncCountryJob::dispatch($countryCode, $run->id)->onQueue(config('geoserver.sync.queue', 'sync'));

        $this->info('Synchronisation lancée. run_id='.$run->id);

        return self::SUCCESS;
    }
}
