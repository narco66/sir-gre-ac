<?php

namespace App\Providers;

use App\Models\Dataset;
use App\Models\GisLayer;
use App\Models\ImportBatch;
use App\Models\Infrastructure;
use App\Models\Measurement;
use App\Models\Station;
use App\Models\SyncRun;
use App\Policies\DatasetPolicy;
use App\Policies\GisLayerPolicy;
use App\Policies\ImportBatchPolicy;
use App\Policies\InfrastructurePolicy;
use App\Policies\MeasurementPolicy;
use App\Policies\StationPolicy;
use App\Policies\SyncRunPolicy;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * The policy mappings for the application.
     */
    protected array $policies = [
        Dataset::class => DatasetPolicy::class,
        Station::class => StationPolicy::class,
        Infrastructure::class => InfrastructurePolicy::class,
        ImportBatch::class => ImportBatchPolicy::class,
        Measurement::class => MeasurementPolicy::class,
        GisLayer::class => GisLayerPolicy::class,
        SyncRun::class => SyncRunPolicy::class,
    ];

    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        RateLimiter::for('api', function (Request $request) {
            return Limit::perMinute(config('sirgre.api.rate_limit', 60))
                ->by($request->user()?->id ?: $request->ip());
        });

        RateLimiter::for('sync-geoserver', function (object $job) {
            return Limit::perMinute(20)->by('geoserver-sync');
        });

        foreach ($this->policies as $model => $policy) {
            Gate::policy($model, $policy);
        }

        Gate::before(function ($user, $ability) {
            // Super admin bypass optionnel.
        });

        Gate::define('access-admin', function ($user) {
            return $user->hasAnyRole(['admin_technical', 'admin_functional', 'admin']);
        });

        Gate::define('manage-referentials', function ($user) {
            return $user->hasAnyRole(['admin_technical', 'admin_functional']);
        });

        Gate::define('view-audit-logs', function ($user) {
            return $user->hasAnyRole(['admin_technical', 'admin_functional', 'admin'])
                || $user->can('audit_logs.view');
        });

        Gate::define('manage-users', function ($user) {
            return $user->hasRole('admin_technical')
                || ($user->hasRole('admin_functional') && $user->can('users.create'));
        });

        Gate::define('manage-sync', function ($user) {
            return $user->can('sync.manage') || $user->hasAnyRole(['admin_technical', 'admin_sig']);
        });

        Gate::define('sync-geoserver', function ($user) {
            return $user->hasAnyRole(['admin_technical', 'admin_functional']);
        });
    }
}
