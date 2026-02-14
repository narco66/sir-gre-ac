<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

/**
 * Seeder pour les rôles et permissions RBAC
 */
class RolesAndPermissionsSeeder extends Seeder
{
    public function run(): void
    {
        // Reset cached roles and permissions
        app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();

        // ====================================================================
        // PERMISSIONS
        // ====================================================================

        // Datasets
        $datasetPermissions = [
            'datasets.view',
            'datasets.view_any',
            'datasets.create',
            'datasets.update',
            'datasets.delete',
            'datasets.export',
            'datasets.submit',      // Soumettre pour validation
            'datasets.review',      // Mettre en revue
            'datasets.validate',    // Valider
            'datasets.publish',     // Publier
            'datasets.retire',      // Retirer
        ];

        // Stations
        $stationPermissions = [
            'stations.view',
            'stations.view_any',
            'stations.create',
            'stations.update',
            'stations.delete',
            'stations.export',
        ];

        // Infrastructures
        $infrastructurePermissions = [
            'infrastructures.view',
            'infrastructures.view_any',
            'infrastructures.create',
            'infrastructures.update',
            'infrastructures.delete',
            'infrastructures.export',
        ];

        // Imports
        $importPermissions = [
            'imports.view',
            'imports.view_any',
            'imports.create',
            'imports.cancel',
            'imports.retry',
        ];

        // Mesures
        $measurementPermissions = [
            'measurements.view',
            'measurements.view_any',
            'measurements.create',
            'measurements.update',
            'measurements.delete',
            'measurements.validate',
            'measurements.export',
        ];

        // Qualité
        $qualityPermissions = [
            'quality_rules.view',
            'quality_rules.view_any',
            'quality_rules.create',
            'quality_rules.update',
            'quality_rules.delete',
            'quality.execute',      // Exécuter contrôle qualité
        ];

        // Couches SIG
        $gisPermissions = [
            'gis_layers.view',
            'gis_layers.view_any',
            'gis_layers.create',
            'gis_layers.update',
            'gis_layers.delete',
            'gis_layers.sync',      // Synchroniser avec GeoServer
        ];

        // Référentiels
        $referentialPermissions = [
            'countries.manage',
            'admin_units.manage',
            'basins.manage',
            'units.manage',
            'parameters.manage',
        ];

        // Administration
        $adminPermissions = [
            'users.view',
            'users.view_any',
            'users.create',
            'users.update',
            'users.delete',
            'institutions.manage',
            'sync.manage',
            'audit_logs.view',
            'settings.manage',
            'data_sources.manage',
        ];

        // Créer toutes les permissions
        $allPermissions = array_merge(
            $datasetPermissions,
            $stationPermissions,
            $infrastructurePermissions,
            $importPermissions,
            $measurementPermissions,
            $qualityPermissions,
            $gisPermissions,
            $referentialPermissions,
            $adminPermissions
        );

        foreach ($allPermissions as $permission) {
            Permission::findOrCreate($permission);
        }

        // ====================================================================
        // RÔLES
        // ====================================================================

        // 1. Admin Technique - Accès complet
        $adminTechnical = Role::findOrCreate('admin_technical');
        $adminTechnical->givePermissionTo(Permission::all());

        // 2. Admin Fonctionnel - Gestion métier sans administration système
        $adminFunctional = Role::findOrCreate('admin_functional');
        $adminFunctionalDatasetPermissions = array_values(array_diff($datasetPermissions, ['datasets.publish']));
        $adminFunctional->givePermissionTo([
            ...$adminFunctionalDatasetPermissions,
            ...$stationPermissions,
            ...$infrastructurePermissions,
            ...$importPermissions,
            ...$measurementPermissions,
            ...$qualityPermissions,
            ...$gisPermissions,
            ...$referentialPermissions,
            'users.view',
            'users.view_any',
            'sync.manage',
            'audit_logs.view',
        ]);

        // 3. Validateur - Peut valider et publier
        $validator = Role::findOrCreate('validator');
        $validator->givePermissionTo([
            'datasets.view',
            'datasets.view_any',
            'datasets.review',
            'datasets.validate',
            'datasets.publish',
            'datasets.retire',
            'stations.view',
            'stations.view_any',
            'infrastructures.view',
            'infrastructures.view_any',
            'measurements.view',
            'measurements.view_any',
            'measurements.validate',
            'quality_rules.view',
            'quality_rules.view_any',
            'quality.execute',
            'gis_layers.view',
            'gis_layers.view_any',
            'imports.view',
            'imports.view_any',
        ]);

        // 4. Expert - Peut créer et modifier des données
        $expert = Role::findOrCreate('expert');
        $expert->givePermissionTo([
            'datasets.view',
            'datasets.view_any',
            'datasets.create',
            'datasets.update',
            'datasets.submit',
            'datasets.export',
            'stations.view',
            'stations.view_any',
            'stations.create',
            'stations.update',
            'stations.export',
            'infrastructures.view',
            'infrastructures.view_any',
            'infrastructures.create',
            'infrastructures.update',
            'infrastructures.export',
            'imports.view',
            'imports.view_any',
            'imports.create',
            'measurements.view',
            'measurements.view_any',
            'measurements.create',
            'measurements.update',
            'measurements.export',
            'quality_rules.view',
            'quality_rules.view_any',
            'gis_layers.view',
            'gis_layers.view_any',
        ]);

        // 5. Lecteur - Lecture seule
        $reader = Role::findOrCreate('reader');
        $reader->givePermissionTo([
            'datasets.view',
            'datasets.view_any',
            'stations.view',
            'stations.view_any',
            'infrastructures.view',
            'infrastructures.view_any',
            'measurements.view',
            'measurements.view_any',
            'quality_rules.view',
            'quality_rules.view_any',
            'gis_layers.view',
            'gis_layers.view_any',
        ]);

        // ====================================================================
        // RÔLES SIG INSTITUTIONNELS (complémentaires, rétrocompatibles)
        // ====================================================================

        // 6. admin_sig - Gouvernance SIG complète
        $adminSig = Role::findOrCreate('admin_sig');
        $adminSig->givePermissionTo([
            ...$gisPermissions,
            ...$importPermissions,
            ...$qualityPermissions,
            'datasets.view',
            'datasets.view_any',
            'datasets.export',
            'sync.manage',
            'audit_logs.view',
        ]);

        // 7. editeur_sig - Edition des couches/styles sans publication finale
        $editeurSig = Role::findOrCreate('editeur_sig');
        $editeurSig->givePermissionTo([
            'gis_layers.view',
            'gis_layers.view_any',
            'gis_layers.create',
            'gis_layers.update',
            'imports.view',
            'imports.view_any',
            'imports.create',
            'quality_rules.view',
            'quality_rules.view_any',
        ]);

        // 8. validateur_sig - Validation/promotion SIG
        $validateurSig = Role::findOrCreate('validateur_sig');
        $validateurSig->givePermissionTo([
            'gis_layers.view',
            'gis_layers.view_any',
            'gis_layers.update',
            'gis_layers.sync',
            'imports.view',
            'imports.view_any',
            'quality.execute',
            'sync.manage',
            'audit_logs.view',
        ]);

        // 9. analyste - Lecture analytique/exports
        $analyste = Role::findOrCreate('analyste');
        $analyste->givePermissionTo([
            'datasets.view',
            'datasets.view_any',
            'datasets.export',
            'stations.view',
            'stations.view_any',
            'stations.export',
            'measurements.view',
            'measurements.view_any',
            'measurements.export',
            'gis_layers.view',
            'gis_layers.view_any',
        ]);

        // 10. public - Profil applicatif minimal
        $publicRole = Role::findOrCreate('public');
        $publicRole->givePermissionTo([
            'datasets.view',
            'gis_layers.view',
        ]);

        $this->command->info('Rôles et permissions créés avec succès.');
    }
}

