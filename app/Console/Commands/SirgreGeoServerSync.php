<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Http;

/**
 * Commande pour synchroniser les couches avec GeoServer
 */
class SirgreGeoServerSync extends Command
{
    protected $signature = 'sirgre:geoserver:sync
                            {--layer= : Couche spécifique à synchroniser}
                            {--dry-run : Afficher les actions sans les exécuter}';

    protected $description = 'Synchronise les couches SIG avec GeoServer';

    protected string $baseUrl;
    protected string $workspace;
    protected string $datastore;

    public function handle(): int
    {
        $this->baseUrl = config('geoserver.url');
        $this->workspace = config('geoserver.workspace');
        $this->datastore = config('geoserver.datastore');

        $this->info('');
        $this->info('Synchronisation GeoServer - SIR-GRE-AC');
        $this->info('======================================');
        $this->info('');

        // 1. Vérifier la connexion à GeoServer
        $this->info('1. Vérification de la connexion à GeoServer...');
        if (!$this->checkGeoServerConnection()) {
            $this->error('   ✗ Impossible de se connecter à GeoServer');
            $this->error('   URL: ' . $this->baseUrl);
            return self::FAILURE;
        }
        $this->info('   ✓ Connexion GeoServer établie');

        // 2. Vérifier/créer le workspace
        $this->info('2. Vérification du workspace...');
        if (!$this->ensureWorkspaceExists()) {
            $this->error('   ✗ Erreur lors de la création du workspace');
            return self::FAILURE;
        }
        $this->info('   ✓ Workspace "' . $this->workspace . '" prêt');

        // 3. Vérifier/créer le datastore PostGIS
        $this->info('3. Vérification du datastore PostGIS...');
        if (!$this->ensureDatastoreExists()) {
            $this->error('   ✗ Erreur lors de la création du datastore');
            return self::FAILURE;
        }
        $this->info('   ✓ Datastore "' . $this->datastore . '" prêt');

        // 4. Synchroniser les couches
        $this->info('4. Synchronisation des couches...');
        $layers = config('geoserver.layers');

        if ($specificLayer = $this->option('layer')) {
            $layers = array_filter($layers, fn($key) => $key === $specificLayer, ARRAY_FILTER_USE_KEY);
        }

        foreach ($layers as $name => $config) {
            $this->syncLayer($name, $config);
        }

        $this->info('');
        $this->info('✓ Synchronisation GeoServer terminée');
        $this->info('');

        return self::SUCCESS;
    }

    protected function checkGeoServerConnection(): bool
    {
        try {
            $response = Http::withBasicAuth(
                config('geoserver.username'),
                config('geoserver.password')
            )->timeout(config('geoserver.timeout.connect', 10))
            ->get($this->baseUrl . '/rest/about/version.json');

            return $response->successful();
        } catch (\Exception $e) {
            $this->error('   Exception: ' . $e->getMessage());
            return false;
        }
    }

    protected function ensureWorkspaceExists(): bool
    {
        if ($this->option('dry-run')) {
            $this->line('   [DRY-RUN] Vérification du workspace ' . $this->workspace);
            return true;
        }

        try {
            $response = Http::withBasicAuth(
                config('geoserver.username'),
                config('geoserver.password')
            )->get($this->baseUrl . '/rest/workspaces/' . $this->workspace . '.json');

            if ($response->successful()) {
                return true;
            }

            // Créer le workspace
            $createResponse = Http::withBasicAuth(
                config('geoserver.username'),
                config('geoserver.password')
            )->withHeaders(['Content-Type' => 'application/json'])
            ->post($this->baseUrl . '/rest/workspaces', [
                'workspace' => ['name' => $this->workspace]
            ]);

            return $createResponse->successful();
        } catch (\Exception $e) {
            $this->error('   Exception: ' . $e->getMessage());
            return false;
        }
    }

    protected function ensureDatastoreExists(): bool
    {
        if ($this->option('dry-run')) {
            $this->line('   [DRY-RUN] Vérification du datastore ' . $this->datastore);
            return true;
        }

        try {
            $response = Http::withBasicAuth(
                config('geoserver.username'),
                config('geoserver.password')
            )->get($this->baseUrl . '/rest/workspaces/' . $this->workspace . '/datastores/' . $this->datastore . '.json');

            if ($response->successful()) {
                return true;
            }

            // Créer le datastore PostGIS
            $postgisConfig = config('geoserver.postgis');
            $createResponse = Http::withBasicAuth(
                config('geoserver.username'),
                config('geoserver.password')
            )->withHeaders(['Content-Type' => 'application/json'])
            ->post($this->baseUrl . '/rest/workspaces/' . $this->workspace . '/datastores', [
                'dataStore' => [
                    'name' => $this->datastore,
                    'type' => 'PostGIS',
                    'enabled' => true,
                    'connectionParameters' => [
                        'entry' => [
                            ['@key' => 'host', '$' => $postgisConfig['host']],
                            ['@key' => 'port', '$' => $postgisConfig['port']],
                            ['@key' => 'database', '$' => $postgisConfig['database']],
                            ['@key' => 'schema', '$' => $postgisConfig['schema']],
                            ['@key' => 'user', '$' => $postgisConfig['user']],
                            ['@key' => 'passwd', '$' => $postgisConfig['password']],
                            ['@key' => 'dbtype', '$' => 'postgis'],
                        ]
                    ]
                ]
            ]);

            return $createResponse->successful();
        } catch (\Exception $e) {
            $this->error('   Exception: ' . $e->getMessage());
            return false;
        }
    }

    protected function syncLayer(string $name, array $config): void
    {
        if ($this->option('dry-run')) {
            $this->line("   [DRY-RUN] Synchronisation de la couche: {$name}");
            return;
        }

        $this->line("   → Couche: {$name}");

        try {
            // Vérifier si la couche existe
            $response = Http::withBasicAuth(
                config('geoserver.username'),
                config('geoserver.password')
            )->get($this->baseUrl . '/rest/workspaces/' . $this->workspace . '/datastores/' . $this->datastore . '/featuretypes/' . $name . '.json');

            if ($response->successful()) {
                $this->info("     ✓ Couche existante");
                return;
            }

            // Créer la couche
            $createResponse = Http::withBasicAuth(
                config('geoserver.username'),
                config('geoserver.password')
            )->withHeaders(['Content-Type' => 'application/json'])
            ->post($this->baseUrl . '/rest/workspaces/' . $this->workspace . '/datastores/' . $this->datastore . '/featuretypes', [
                'featureType' => [
                    'name' => $name,
                    'nativeName' => $config['table'],
                    'srs' => 'EPSG:' . $config['srid'],
                ]
            ]);

            if ($createResponse->successful()) {
                $this->info("     ✓ Couche créée");
            } else {
                $this->warn("     ⚠ Erreur lors de la création: " . $createResponse->status());
            }
        } catch (\Exception $e) {
            $this->error("     ✗ Exception: " . $e->getMessage());
        }
    }
}
