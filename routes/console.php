<?php

use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

/*
|--------------------------------------------------------------------------
| Console Routes - SIR-GRE-AC
|--------------------------------------------------------------------------
*/

// Tâches planifiées
Schedule::command('queue:work --stop-when-empty')
    ->everyMinute()
    ->withoutOverlapping();

// Nettoyage des anciens lots d'import (staging)
Schedule::command('model:prune', ['--model' => 'App\Models\ImportBatch'])
    ->daily()
    ->at('02:00');

// Synchronisation GeoServer (optionnel, exécuter manuellement si nécessaire)
// Schedule::command('sirgre:geoserver:sync')->dailyAt('03:00');

// Calcul des scores qualité (pour les datasets modifiés)
// Schedule::command('sirgre:quality:recalculate --pending')->hourly();

// Commande de test
Artisan::command('sirgre:version', function () {
    $this->info('SIR-GRE-AC v' . config('sirgre.version', '1.0.0'));
    $this->info(config('sirgre.full_name'));
    $this->info(config('sirgre.organization'));
})->purpose('Affiche la version de SIR-GRE-AC');
