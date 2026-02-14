<?php

namespace App\Http\Controllers;

use App\Models\AdminUnit;
use App\Models\Basin;
use App\Models\Country;
use App\Models\Infrastructure;
use App\Models\MapLayer;
use App\Models\Station;
use App\Services\GeoServerService;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Str;
use Illuminate\Support\Collection;
use Illuminate\View\View;

class CountryController extends Controller
{
    public function __construct(
        private readonly GeoServerService $geoServerService
    ) {}

    public function index(): View
    {
        $countries = Country::query()
            ->where('is_active', true)
            ->where('is_ceeac_member', true)
            ->orderBy('name')
            ->get(['id', 'name', 'slug', 'code_iso2', 'code_iso3', 'capital', 'bbox']);

        return view('etats.index', [
            'countries' => $countries,
        ]);
    }

    public function showByCode(string $code): View
    {
        $country = Country::query()
            ->where('code_iso2', strtoupper($code))
            ->where('is_active', true)
            ->firstOrFail();

        return $this->show($country->slug ?: Str::slug($country->name));
    }
    public function show(string $slug): View
    {
        $country = $this->resolveCountry($slug);
        $mapLayers = $this->buildCountryLayers($country);
        $layers = collect($mapLayers);

        $bbox = $country->bbox;
        if (!$this->isValidBbox($bbox)) {
            $bbox = $this->computeBboxFromStations($country);
        }

        $stats = [
            'stations' => Station::query()->where('country_id', $country->id)->count(),
            'infrastructures' => Infrastructure::query()->where('country_id', $country->id)->count(),
            'basins' => Basin::query()->whereJsonContains('countries', $country->code_iso2)->count(),
            'admin_units' => AdminUnit::query()->where('country_id', $country->id)->count(),
            'map_layers' => $layers->count(),
        ];

        return view('etats.show', [
            'country' => $country,
            'bbox' => $bbox,
            'stats' => $stats,
            'layerCategories' => $layers->groupBy('category'),
            'layersEndpoint' => route('states.layers', ['slug' => $country->slug ?: Str::slug($country->name)]),
            'geoserverBaseUrl' => $this->geoServerService->baseUrl(),
        ]);
    }

    public function layers(string $slug): JsonResponse
    {
        $country = $this->resolveCountry($slug);
        $layers = $this->buildCountryLayers($country);

        return response()->json([
            'data' => [
                'country' => [
                    'name' => $country->name,
                    'slug' => $country->slug ?: Str::slug($country->name),
                    'iso3' => $country->code_iso3,
                ],
                'categories' => collect($layers)->groupBy('category')->map(function (Collection $items) {
                    return $items->values();
                })->toArray(),
                'layers' => $layers,
            ],
        ]);
    }

    public function layerHits(string $slug): JsonResponse
    {
        $country = $this->resolveCountry($slug);
        $layers = $this->countryLayersQuery($country)->get();

        $data = $layers->map(function (MapLayer $layer) use ($country) {
            $cqlFilter = null;
            if (!empty($layer->country_filter_field)) {
                $cqlFilter = sprintf("%s='%s'", $layer->country_filter_field, $country->code_iso3);
            }

            $hits = $this->geoServerService->getWfsHits(
                $layer->geoserver_layer_name,
                $cqlFilter,
                $country->geoserver_workspace
            );

            return [
                'code' => $layer->code,
                'title' => $layer->title,
                'hits' => $hits,
                'has_data' => is_int($hits) ? $hits > 0 : null,
            ];
        })->values();

        return response()->json([
            'data' => [
                'country' => [
                    'name' => $country->name,
                    'slug' => $country->slug ?: Str::slug($country->name),
                ],
                'layers' => $data,
            ],
        ]);
    }

    private function isValidBbox(mixed $bbox): bool
    {
        if (!is_array($bbox) || count($bbox) !== 4) {
            return false;
        }

        foreach ($bbox as $coord) {
            if (!is_numeric($coord)) {
                return false;
            }
        }

        return true;
    }

    /**
     * @return array<int, float>|null
     */
    private function computeBboxFromStations(Country $country): ?array
    {
        $aggregate = Station::query()
            ->where('country_id', $country->id)
            ->selectRaw('MIN(longitude) as minx, MIN(latitude) as miny, MAX(longitude) as maxx, MAX(latitude) as maxy')
            ->first();

        if (!$aggregate || $aggregate->minx === null || $aggregate->miny === null || $aggregate->maxx === null || $aggregate->maxy === null) {
            return null;
        }

        return [
            (float) $aggregate->minx,
            (float) $aggregate->miny,
            (float) $aggregate->maxx,
            (float) $aggregate->maxy,
        ];
    }

    private function resolveCountry(string $slug): Country
    {
        $country = Country::query()
            ->where('slug', $slug)
            ->where('is_active', true)
            ->where('is_ceeac_member', true)
            ->first();

        if (!$country) {
            $country = Country::query()
                ->where('is_active', true)
                ->where('is_ceeac_member', true)
                ->get()
                ->first(fn (Country $item): bool => Str::slug($item->name) === $slug);
        }

        abort_if(!$country, 404);

        return $country;
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    private function buildCountryLayers(Country $country): array
    {
        return $this->countryLayersQuery($country)
            ->orderBy('display_order')
            ->orderBy('title')
            ->get()
            ->map(function (MapLayer $layer) use ($country) {
                $cqlFilter = null;
                if (!empty($layer->country_filter_field)) {
                    $cqlFilter = sprintf("%s='%s'", $layer->country_filter_field, $country->code_iso3);
                }

                return [
                    'id' => $layer->id,
                    'title' => $layer->title,
                    'code' => $layer->code,
                    'category' => $layer->category,
                    'service_type' => strtoupper($layer->service_type),
                    'layer_name' => $layer->geoserver_layer_name,
                    'style' => $layer->style,
                    'opacity' => (float) $layer->opacity,
                    'min_zoom' => $layer->min_zoom,
                    'max_zoom' => $layer->max_zoom,
                    'legend_url' => $this->geoServerService->getLegendUrl($layer->geoserver_layer_name, $layer->style),
                    'wms_url' => $this->geoServerService->getWmsBaseUrl($country->geoserver_workspace),
                    'wmts_url' => $this->geoServerService->getWmtsTileUrl($layer->geoserver_layer_name, $layer->style),
                    'cql_filter' => $cqlFilter,
                ];
            })
            ->values()
            ->all();
    }

    private function countryLayersQuery(Country $country)
    {
        return MapLayer::query()
            ->active()
            ->where(function ($query) use ($country) {
                $query
                    ->whereNull('country_scope')
                    ->orWhere('country_scope', 'global')
                    ->orWhereHas('countries', fn ($q) => $q->where('countries.id', $country->id));
            });
    }
}




