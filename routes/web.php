<?php

use App\Http\Controllers\Admin\AdminLandingController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\DatasetController;
use App\Http\Controllers\Admin\LayerCatalogController;
use App\Http\Controllers\Admin\OGCServiceController;
use App\Http\Controllers\Admin\StyleBindingWizardController;
use App\Http\Controllers\Admin\StationController;
use App\Http\Controllers\Admin\MeasurementController;
use App\Http\Controllers\Admin\InfrastructureController;
use App\Http\Controllers\Admin\ImportController;
use App\Http\Controllers\Admin\GisLayerController;
use App\Http\Controllers\Admin\GisStyleController;
use App\Http\Controllers\Admin\AuditLogController;
use App\Http\Controllers\Admin\InstitutionController;
use App\Http\Controllers\Admin\InstitutionPartnerController;
use App\Http\Controllers\Admin\PermissionController;
use App\Http\Controllers\Admin\RoleController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Admin\SyncController;
use App\Http\Controllers\ApiController;
use App\Http\Controllers\CatalogueController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\CountryController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\DocumentationController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\IndicatorsController;
use App\Http\Controllers\MapController;
use App\Http\Controllers\PagesController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes - SIR-GRE-AC
|--------------------------------------------------------------------------
*/

// Page d'accueil publique
Route::get('/', [HomeController::class, 'index'])->name('home');

// Lang switcher
Route::get('lang/{locale}', function (string $locale) {
    $allowed = ['fr', 'en', 'pt', 'es'];
    if (in_array($locale, $allowed, true)) {
        session()->put('locale', $locale);
    }

    return redirect()->back()->withInput();
})->name('lang.switch');

// Pages publiques
Route::get('/a-propos', [PagesController::class, 'about'])->name('about');
Route::get('/gouvernance', [PagesController::class, 'governance'])->name('governance');
Route::get('/catalogue', [CatalogueController::class, 'index'])->name('catalogue.index');
Route::get('/catalogue/{dataset}', [CatalogueController::class, 'show'])->name('catalogue.show');
Route::get('/carte', [MapController::class, 'index'])->name('map.index');
Route::get('/indicateurs', [IndicatorsController::class, 'index'])->name('indicators.index');
Route::get('/indicateurs/data', [IndicatorsController::class, 'data'])->name('indicators.data');
Route::get('/api', [ApiController::class, 'index'])->name('api.index');
Route::get('/documentation', [DocumentationController::class, 'index'])->name('documentation.index');
Route::get('/documentation/{guide}', [DocumentationController::class, 'show'])->name('documentation.show');
Route::get('/documentation/{guide}/download', [DocumentationController::class, 'download'])->name('documentation.download');
Route::get('/contact', [ContactController::class, 'create'])->name('contact.create');
Route::post('/contact', [ContactController::class, 'store'])
    ->middleware('throttle:6,1')
    ->name('contact.store');
Route::get('/etats', [CountryController::class, 'index'])->name('states.index');
Route::get('/etats/{slug}/layers', [CountryController::class, 'layers'])->name('states.layers');
Route::get('/etats/{slug}/layers/hits', [CountryController::class, 'layerHits'])->name('states.layers.hits');
Route::get('/etats/{slug}', [CountryController::class, 'show'])->name('states.show');
Route::get('/pays', [CountryController::class, 'index'])->name('countries.index');
Route::get('/pays/{code}', [CountryController::class, 'showByCode'])->name('countries.show');
Route::get('/mentions-legales', [PagesController::class, 'legal'])->name('legal');
Route::get('/politique-confidentialite', [PagesController::class, 'privacy'])->name('privacy');
Route::get('/accessibilite', [PagesController::class, 'accessibility'])->name('accessibility');

// Routes d'authentification (Laravel Breeze)
require __DIR__.'/auth.php';

// Routes protÃ©gÃ©es (back-office)
Route::middleware(['auth', 'verified'])->group(function () {

    // Dashboard principal
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Profil utilisateur
    Route::prefix('profile')->name('profile.')->group(function () {
        Route::get('/', [\App\Http\Controllers\ProfileController::class, 'edit'])->name('edit');
        Route::patch('/', [\App\Http\Controllers\ProfileController::class, 'update'])->name('update');
        Route::delete('/', [\App\Http\Controllers\ProfileController::class, 'destroy'])->name('destroy');
    });


    Route::middleware('permission:sync.manage')->group(function () {
        Route::get('/api/sync/runs/{run}', [SyncController::class, 'runStatus'])->name('api.sync.runs.status');
    });
    // Modules back-office
    Route::prefix('admin')->name('admin.')->group(function () {

        // Landing admin (controle par role)
        Route::get('/', [AdminLandingController::class, 'index'])
            ->middleware('role:admin_technical|admin_functional|admin')
            ->name('landing');

        // Dashboard admin detaille
        Route::get('/dashboard', [AdminDashboardController::class, 'index'])
            ->middleware('role:admin_technical|admin_functional|admin')
            ->name('dashboard');

        // Datasets (Gouvernance des donnÃ©es)
        Route::resource('datasets', DatasetController::class);
        Route::prefix('datasets/{dataset}')->name('datasets.')->group(function () {
            Route::post('submit', [DatasetController::class, 'submit'])->name('submit');
            Route::get('submit', [DatasetController::class, 'submitGet'])->name('submit.get');
            Route::post('validate', [DatasetController::class, 'validateDataset'])->name('validate');
            Route::post('reject', [DatasetController::class, 'reject'])->name('reject');
            Route::post('publish', [DatasetController::class, 'publish'])->name('publish');
            Route::post('retire', [DatasetController::class, 'retire'])->name('retire');
            Route::get('export', [DatasetController::class, 'export'])->name('export');
            Route::get('quality', [DatasetController::class, 'quality'])->name('quality');
        });

        // Workflows
        Route::get('workflows', [\App\Http\Controllers\Admin\WorkflowController::class, 'index'])->name('workflows.index');


        // Stations
        Route::get('stations/export', [StationController::class, 'exportGeoJson'])->name('stations.export');
        Route::get('stations/export-corrected', [StationController::class, 'exportCorrected'])->name('stations.export-corrected');
        Route::post('stations/fix-coordinates', [StationController::class, 'fixCoordinates'])->name('stations.fix-coordinates');
        Route::resource('stations', StationController::class);

        // Mesures
        Route::resource('measurements', MeasurementController::class);
        Route::prefix('measurements/{measurement}')->name('measurements.')->group(function () {
            Route::post('validate', [MeasurementController::class, 'validateMeasurement'])->name('validate');
            Route::post('reject', [MeasurementController::class, 'reject'])->name('reject');
        });

        // Infrastructures
        Route::resource('infrastructures', InfrastructureController::class);
        Route::get('infrastructures/{infrastructure}/export', [InfrastructureController::class, 'export'])->name('infrastructures.export');

        // Imports / ETL
        Route::resource('imports', ImportController::class)->only(['index', 'create', 'store', 'show']);
        Route::get('sig-imports', [\App\Http\Controllers\Admin\SigImportController::class, 'index'])->name('sig-imports.index');
        Route::get('sig-imports/create', [\App\Http\Controllers\Admin\SigImportController::class, 'create'])->name('sig-imports.create');
        Route::post('sig-imports', [\App\Http\Controllers\Admin\SigImportController::class, 'store'])->name('sig-imports.store');
        Route::prefix('imports/{import}')->name('imports.')->group(function () {
            Route::post('cancel', [ImportController::class, 'cancel'])->name('cancel');
            Route::post('retry', [ImportController::class, 'retry'])->name('retry');
            Route::get('download-errors', [ImportController::class, 'downloadErrors'])->name('download-errors');
        });

        // Couches SIG
        Route::resource('gis-layers', GisLayerController::class);
        Route::resource('styles', GisStyleController::class);
        Route::post('styles/{style}/publish', [GisStyleController::class, 'publish'])->name('styles.publish');
        Route::post('styles/{style}/rollback/{version}', [GisStyleController::class, 'rollback'])->name('styles.rollback');
        Route::get('styles/{style}/diff-export', [GisStyleController::class, 'exportDiff'])->name('styles.diff-export');
        Route::get('styles-wizard', [StyleBindingWizardController::class, 'index'])->name('styles-wizard.index');
        Route::post('styles-wizard', [StyleBindingWizardController::class, 'apply'])->name('styles-wizard.apply');
        Route::get('layers', [LayerCatalogController::class, 'index'])->name('layers.index');
        Route::get('layers/zoom-switch', [LayerCatalogController::class, 'zoomSwitch'])->name('layers.zoom-switch');
        Route::prefix('gis-layers/{gis_layer}')->name('gis-layers.')->group(function () {
            Route::post('sync', [GisLayerController::class, 'sync'])->name('sync');
            Route::post('toggle', [GisLayerController::class, 'toggle'])->name('toggle');
        });

        // Synchronisation GeoServer
        Route::middleware('permission:sync.manage')->group(function () {
            Route::get('sync', [SyncController::class, 'index'])->name('sync.index');
            Route::get('sync/{country}', [SyncController::class, 'country'])->name('sync.country');
            Route::post('sync/{country}/run', [SyncController::class, 'run'])->name('sync.run.start');
            Route::get('sync/runs/{run}', [SyncController::class, 'runShow'])->name('sync.run');
        });
        // Services OGC / GeoServer
        Route::get('geoserver', [OGCServiceController::class, 'index'])->name('geoserver.index');
        Route::get('geoserver/health', [OGCServiceController::class, 'health'])->name('geoserver.health');

        // Audit Logs (lecture seule)
        Route::get('audit', [AuditLogController::class, 'index'])->name('audit.index');
        Route::get('audit/{auditLog}', [AuditLogController::class, 'show'])->name('audit.show');
        Route::get('audit/export', [AuditLogController::class, 'export'])->name('audit.export');

        // Administration (rÃ©servÃ© aux admins techniques/fonctionnels)
        Route::middleware(['role:admin_technical|admin_functional'])->prefix('settings')->name('settings.')->group(function () {
            // Institutions
            Route::resource('institutions', InstitutionController::class);

            // Partenariats institutionnels
            Route::get('institution-partners', [InstitutionPartnerController::class, 'index'])->name('institution-partners.index');
            Route::post('institution-partners', [InstitutionPartnerController::class, 'store'])->name('institution-partners.store');
            Route::post('institution-partners/{partnership}/toggle', [InstitutionPartnerController::class, 'toggle'])->name('institution-partners.toggle');
            Route::delete('institution-partners/{partnership}', [InstitutionPartnerController::class, 'destroy'])->name('institution-partners.destroy');
            // Utilisateurs
            Route::resource('users', UserController::class);
            Route::post('users/{user}/toggle', [UserController::class, 'toggle'])->name('users.toggle');
            Route::post('users/{user}/reset-password', [UserController::class, 'resetPassword'])->name('users.reset-password');

            // Rôles & permissions
            Route::resource('roles', RoleController::class)->except(['show']);
            Route::resource('permissions', PermissionController::class)->except(['show']);
        });

        // RÃ©fÃ©rentiels (lecture seule pour la plupart des utilisateurs)
        Route::prefix('referentiels')->name('referentiels.')->group(function () {
            Route::get('countries/create', [\App\Http\Controllers\Admin\ReferentielController::class, 'createCountry'])->name('countries.create');
            Route::post('countries', [\App\Http\Controllers\Admin\ReferentielController::class, 'storeCountry'])->name('countries.store');
            Route::get('countries', [\App\Http\Controllers\Admin\ReferentielController::class, 'countries'])->name('countries');
            Route::get('basins/create', [\App\Http\Controllers\Admin\ReferentielController::class, 'createBasin'])->name('basins.create');
            Route::post('basins', [\App\Http\Controllers\Admin\ReferentielController::class, 'storeBasin'])->name('basins.store');
            Route::get('basins', [\App\Http\Controllers\Admin\ReferentielController::class, 'basins'])->name('basins');
            Route::get('parameters/create', [\App\Http\Controllers\Admin\ReferentielController::class, 'createParameter'])->name('parameters.create');
            Route::post('parameters', [\App\Http\Controllers\Admin\ReferentielController::class, 'storeParameter'])->name('parameters.store');
            Route::get('parameters', [\App\Http\Controllers\Admin\ReferentielController::class, 'parameters'])->name('parameters');
            Route::get('units/create', [\App\Http\Controllers\Admin\ReferentielController::class, 'createUnit'])->name('units.create');
            Route::post('units', [\App\Http\Controllers\Admin\ReferentielController::class, 'storeUnit'])->name('units.store');
            Route::get('units', [\App\Http\Controllers\Admin\ReferentielController::class, 'units'])->name('units');
            Route::get('quality-rules/create', [\App\Http\Controllers\Admin\ReferentielController::class, 'createQualityRule'])->name('quality-rules.create');
            Route::post('quality-rules', [\App\Http\Controllers\Admin\ReferentielController::class, 'storeQualityRule'])->name('quality-rules.store');
            Route::get('quality-rules', [\App\Http\Controllers\Admin\ReferentielController::class, 'qualityRules'])->name('quality-rules');
        });
    });
});







