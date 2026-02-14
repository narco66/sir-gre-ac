<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StartCountrySyncRequest;
use App\Jobs\SyncCountryJob;
use App\Models\Country;
use App\Models\GeoServerSource;
use App\Models\SyncRun;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class SyncController extends Controller
{
    public function index(): View
    {
        Gate::authorize('viewAny', SyncRun::class);

        $countries = Country::query()
            ->where('is_active', true)
            ->where('is_ceeac_member', true)
            ->orderBy('name')
            ->get();

        $lastRuns = SyncRun::query()
            ->select('country_code')
            ->selectRaw('MAX(created_at) as latest_created_at')
            ->groupBy('country_code')
            ->get()
            ->keyBy('country_code');

        return view('admin.sync.index', [
            'countries' => $countries,
            'lastRuns' => $lastRuns,
        ]);
    }

    public function country(string $country): View
    {
        Gate::authorize('viewAny', SyncRun::class);

        $countryModel = $this->resolveCountry($country);

        $sources = GeoServerSource::query()
            ->where('country_code', $countryModel->code_iso2)
            ->orderBy('priority')
            ->orderBy('theme')
            ->get();

        $runs = SyncRun::query()
            ->where('country_code', $countryModel->code_iso2)
            ->latest()
            ->limit(20)
            ->get();

        $running = $runs->first(fn (SyncRun $run) => $run->status === SyncRun::STATUS_RUNNING);

        return view('admin.sync.country', [
            'country' => $countryModel,
            'sources' => $sources,
            'runs' => $runs,
            'runningRun' => $running,
        ]);
    }

    public function run(StartCountrySyncRequest $request, string $country): RedirectResponse
    {
        Gate::authorize('create', SyncRun::class);

        $countryModel = $this->resolveCountry($country);

        $running = SyncRun::query()
            ->where('country_code', $countryModel->code_iso2)
            ->where('status', SyncRun::STATUS_RUNNING)
            ->exists();

        if ($running) {
            return redirect()
                ->route('admin.sync.country', ['country' => strtolower($countryModel->code_iso2)])
                ->with('error', 'Une synchronisation est déjà en cours pour ce pays.');
        }

        $run = SyncRun::query()->create([
            'id' => (string) str()->uuid(),
            'country_code' => $countryModel->code_iso2,
            'status' => SyncRun::STATUS_PENDING,
            'requested_by' => $request->user()?->id,
            'logs_json' => ['Lancement manuel via interface admin'],
        ]);

        SyncCountryJob::dispatch($countryModel->code_iso2, $run->id)->onQueue(config('geoserver.sync.queue', 'sync'));

        return redirect()->route('admin.sync.run', ['run' => $run->id])
            ->with('success', 'Synchronisation lancée.');
    }

    public function runShow(string $run): View
    {
        $syncRun = SyncRun::query()->with(['items.source', 'requestedBy'])->findOrFail($run);
        Gate::authorize('view', $syncRun);

        return view('admin.sync.run', [
            'run' => $syncRun,
        ]);
    }

    public function runStatus(Request $request, string $run): JsonResponse
    {
        $syncRun = SyncRun::query()->with('items.source')->findOrFail($run);
        Gate::authorize('view', $syncRun);

        return response()->json([
            'id' => $syncRun->id,
            'country_code' => $syncRun->country_code,
            'status' => $syncRun->status,
            'started_at' => optional($syncRun->started_at)?->toIso8601String(),
            'ended_at' => optional($syncRun->ended_at)?->toIso8601String(),
            'done_layers' => $syncRun->done_layers,
            'total_layers' => $syncRun->total_layers,
            'total_features' => $syncRun->total_features,
            'inserted' => $syncRun->inserted,
            'updated' => $syncRun->updated,
            'skipped' => $syncRun->skipped,
            'deleted' => $syncRun->deleted,
            'errors_count' => $syncRun->errors_count,
            'items' => $syncRun->items->map(fn ($item) => [
                'id' => $item->id,
                'layer' => $item->source?->layer_name,
                'theme' => $item->source?->theme,
                'status' => $item->status,
                'fetched' => $item->fetched,
                'inserted' => $item->inserted,
                'updated' => $item->updated,
                'skipped' => $item->skipped,
                'deleted' => $item->deleted,
                'errors' => $item->errors_json,
            ])->values(),
        ]);
    }

    private function resolveCountry(string $countryCodeOrSlug): Country
    {
        $value = strtoupper($countryCodeOrSlug);

        $country = Country::query()
            ->where(function ($query) use ($value, $countryCodeOrSlug) {
                $query->where('code_iso2', $value)
                    ->orWhere('slug', strtolower($countryCodeOrSlug));
            })
            ->where('is_active', true)
            ->firstOrFail();

        return $country;
    }
}
