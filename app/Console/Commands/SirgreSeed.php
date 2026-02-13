<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;

/**
 * Commande pour exécuter les seeders SIR-GRE-AC
 */
class SirgreSeed extends Command
{
    protected $signature = 'sirgre:seed
                            {--class= : Seeder spécifique à exécuter}';

    protected $description = 'Exécute les seeders de base pour SIR-GRE-AC';

    public function handle(): int
    {
        $this->info('Exécution des seeders SIR-GRE-AC...');

        $seeders = [
            'RolesAndPermissionsSeeder',
            'CountriesSeeder',
            'UnitsSeeder',
            'ParametersSeeder',
            'InstitutionsSeeder',
            'BasinsSeeder',
            'QualityRulesSeeder',
        ];

        if ($class = $this->option('class')) {
            $seeders = [$class];
        }

        foreach ($seeders as $seeder) {
            $seederClass = "Database\\Seeders\\{$seeder}";

            if (class_exists($seederClass)) {
                $this->info("  → Exécution de {$seeder}...");
                $this->call('db:seed', ['--class' => $seederClass]);
            } else {
                $this->warn("  → Seeder {$seeder} non trouvé, ignoré");
            }
        }

        $this->info('✓ Seeders terminés');

        return self::SUCCESS;
    }
}
