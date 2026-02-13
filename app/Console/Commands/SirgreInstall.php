<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\DB;

/**
 * Commande d'installation de SIR-GRE-AC
 */
class SirgreInstall extends Command
{
    protected $signature = 'sirgre:install
                            {--fresh : Drop all tables and re-migrate}
                            {--seed : Run seeders after migration}';

    protected $description = 'Installe SIR-GRE-AC: migrations, PostGIS, permissions, seeders';

    public function handle(): int
    {
        $this->info('');
        $this->info('╔════════════════════════════════════════════════════════════════╗');
        $this->info('║  SIR-GRE-AC - Système d\'Information Régional                   ║');
        $this->info('║  Gestion des Ressources en Eau de l\'Afrique Centrale           ║');
        $this->info('╚════════════════════════════════════════════════════════════════╝');
        $this->info('');

        // 1. Vérifier la connexion PostgreSQL
        $this->info('1. Vérification de la connexion PostgreSQL...');
        try {
            DB::connection()->getPdo();
            $this->info('   ✓ Connexion PostgreSQL réussie');
        } catch (\Exception $e) {
            $this->error('   ✗ Erreur de connexion PostgreSQL: ' . $e->getMessage());
            return self::FAILURE;
        }

        // 2. Vérifier et activer PostGIS
        $this->info('2. Vérification de l\'extension PostGIS...');
        try {
            $this->enablePostGIS();
            $this->info('   ✓ Extension PostGIS activée');
        } catch (\Exception $e) {
            $this->error('   ✗ Erreur PostGIS: ' . $e->getMessage());
            $this->warn('   → Assurez-vous que PostGIS est installé sur votre serveur PostgreSQL');
            return self::FAILURE;
        }

        // 3. Migrations
        $this->info('3. Exécution des migrations...');
        $migrateCommand = $this->option('fresh') ? 'migrate:fresh' : 'migrate';
        $this->call($migrateCommand, ['--force' => true]);
        $this->info('   ✓ Migrations terminées');

        // 4. Publication des fichiers de configuration des packages
        $this->info('4. Publication des configurations...');
        $this->call('vendor:publish', [
            '--provider' => 'Spatie\Permission\PermissionServiceProvider',
            '--force' => true,
        ]);
        $this->info('   ✓ Configuration Spatie Permission publiée');

        // 5. Seeders optionnels
        if ($this->option('seed')) {
            $this->info('5. Exécution des seeders...');
            $this->call('sirgre:seed');
            $this->info('   ✓ Seeders terminés');
        }

        // 6. Cache
        $this->info('6. Optimisation du cache...');
        $this->call('config:cache');
        $this->call('route:cache');
        $this->info('   ✓ Cache optimisé');

        $this->info('');
        $this->info('════════════════════════════════════════════════════════════════');
        $this->info(' ✓ Installation de SIR-GRE-AC terminée avec succès!');
        $this->info('');
        $this->info(' Prochaines étapes:');
        $this->info('   1. Configurez GeoServer et exécutez: php artisan sirgre:geoserver:sync');
        $this->info('   2. Créez un utilisateur admin: php artisan sirgre:create-admin');
        $this->info('   3. Lancez le serveur: php artisan serve');
        $this->info('════════════════════════════════════════════════════════════════');
        $this->info('');

        return self::SUCCESS;
    }

    /**
     * Active l'extension PostGIS
     */
    protected function enablePostGIS(): void
    {
        // Vérifier si PostGIS est déjà activé
        $result = DB::select("SELECT extname FROM pg_extension WHERE extname = 'postgis'");

        if (empty($result)) {
            // Activer PostGIS
            DB::statement('CREATE EXTENSION IF NOT EXISTS postgis');
            $this->info('   → Extension PostGIS créée');
        }

        // Vérifier la version
        $version = DB::select("SELECT PostGIS_Version() as version");
        if (!empty($version)) {
            $this->info('   → Version PostGIS: ' . $version[0]->version);
        }
    }
}
