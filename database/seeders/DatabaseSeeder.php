<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

/**
 * Seeder principal pour SIR-GRE-AC
 */
class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->call([
            // 1. Roles et permissions (RBAC)
            RolesAndPermissionsSeeder::class,

            // 2. Referentiels geographiques
            CountriesSeeder::class,

            // 3. Referentiels metier
            UnitsSeeder::class,
            ParametersSeeder::class,

            // 4. Institutions
            InstitutionsSeeder::class,

            // 5. Bassins hydrographiques
            BasinsSeeder::class,

            // 6. Geographie detaillee
            GeographySeeder::class,

            // 7. Regles de qualite
            QualityRulesSeeder::class,

            // 8. Utilisateurs (admin + profils)
            AdminUserSeeder::class,
            UsersSeeder::class,

            // 9. Donnees metiers
            StationsSeeder::class,
            InfrastructuresSeeder::class,
            DatasetsSeeder::class,

            // 10. Flux de donnees
            DataSourcesSeeder::class,
            ImportsSeeder::class,

            // 11. Mesures et agregats
            MeasurementsSeeder::class,

            // 12. SIG et audit
            GisSeeder::class,
            GisInstitutionalStylesSeeder::class,
            MapLayersSeeder::class,`r`n            GeoServerSourcesSeeder::class,
            AuditLogsSeeder::class,
        ]);
    }
}

