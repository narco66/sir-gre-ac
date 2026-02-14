<?php

namespace App\Console\Commands;

use App\Models\GisLayer;
use App\Services\GeoServerService;
use Illuminate\Console\Command;

class SirgreGeoServerSync extends Command
{
    protected $signature = 'sirgre:geoserver:sync
                            {--layer= : Code ou geoserver_layer_name de la couche}
                            {--styles-only : Provisonne uniquement les styles SLD}';

    protected $description = 'Provisionne GeoServer (workspace/datastore/styles) et publie les couches actives';

    public function __construct(
        private readonly GeoServerService $geoServerService
    ) {
        parent::__construct();
    }

    public function handle(): int
    {
        $this->info('GeoServer provisioning - SIR-GRE-AC');

        if (!$this->geoServerService->checkConnection()) {
            $this->error('Connexion GeoServer impossible.');
            return self::FAILURE;
        }

        if (!$this->geoServerService->ensureWorkspace()) {
            $this->error('Echec provisioning workspace.');
            return self::FAILURE;
        }

        if (!$this->geoServerService->ensureDatastore()) {
            $this->error('Echec provisioning datastore.');
            return self::FAILURE;
        }

        $stylesReport = $this->geoServerService->provisionActiveStyles();
        $this->line("Styles: {$stylesReport['provisioned']} provisionnes, {$stylesReport['failed']} en erreur.");

        if ($this->option('styles-only')) {
            return $stylesReport['failed'] > 0 ? self::FAILURE : self::SUCCESS;
        }

        $layers = GisLayer::query()->where('status', 'active');
        if ($this->option('layer')) {
            $target = (string) $this->option('layer');
            $layers->where(function ($query) use ($target) {
                $query->where('code', $target)->orWhere('geoserver_layer_name', $target);
            });
        }

        $published = 0;
        $failed = 0;

        foreach ($layers->get() as $layer) {
            if ($this->geoServerService->publishLayer($layer)) {
                $published++;
                $this->line("OK {$layer->full_layer_name}");
                continue;
            }

            $failed++;
            $this->warn("KO {$layer->full_layer_name}");
        }

        $this->info("Couches publiees: {$published}, echecs: {$failed}");

        return $failed > 0 ? self::FAILURE : self::SUCCESS;
    }
}
