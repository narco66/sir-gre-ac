<?php

namespace Tests\Feature;

use App\Models\Country;
use App\Models\MapLayer;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class CountryPageTest extends TestCase
{
    use RefreshDatabase;

    public function test_country_page_returns_200_for_existing_slug(): void
    {
        $country = Country::factory()->create([
            'name' => 'Gabon',
            'slug' => 'gabon',
            'is_ceeac_member' => true,
            'is_active' => true,
            'bbox' => [8.5, -3.9, 14.5, 2.3],
        ]);

        MapLayer::create([
            'title' => 'Cours d eau',
            'code' => 'test_rivers',
            'category' => 'Hydrographie',
            'geoserver_layer_name' => 'sir_gre_ac:rivers',
            'service_type' => 'WMS',
            'is_active' => true,
            'country_scope' => 'global',
            'country_filter_field' => 'country_iso3',
        ]);

        $response = $this->get(route('states.show', ['slug' => $country->slug]));

        $response->assertOk();
        $response->assertSee('Gabon');
    }

    public function test_country_page_returns_404_for_unknown_slug(): void
    {
        $this->get('/etats/inconnu')->assertNotFound();
    }

    public function test_country_page_works_when_slug_column_is_not_populated(): void
    {
        Country::factory()->create([
            'name' => 'Angola',
            'slug' => null,
            'code_iso3' => 'AGO',
            'is_ceeac_member' => true,
            'is_active' => true,
            'bbox' => [11.5, -18.1, 24.1, -4.3],
        ]);

        $response = $this->get('/etats/angola');

        $response->assertOk();
        $response->assertSee('Angola');
    }

    public function test_country_layers_endpoint_returns_json_payload(): void
    {
        $country = Country::factory()->create([
            'name' => 'Tchad',
            'slug' => 'tchad',
            'code_iso3' => 'TCD',
            'is_ceeac_member' => true,
            'is_active' => true,
        ]);

        MapLayer::create([
            'title' => 'Zones inondables',
            'code' => 'risk_flood_test',
            'category' => 'Risques et aleas',
            'geoserver_layer_name' => 'sir_gre_ac:flood_zones',
            'service_type' => 'WMS',
            'is_active' => true,
            'country_scope' => 'global',
            'country_filter_field' => 'country_iso3',
        ]);

        $response = $this->get(route('states.layers', ['slug' => $country->slug]));

        $response->assertOk()
            ->assertJsonPath('data.country.slug', 'tchad')
            ->assertJsonPath('data.layers.0.code', 'risk_flood_test');
    }

    public function test_country_layers_hits_endpoint_filters_by_wfs_hits(): void
    {
        Http::fake([
            '*' => Http::response('<wfs:FeatureCollection numberMatched="3" />', 200, ['Content-Type' => 'text/xml']),
        ]);

        $country = Country::factory()->create([
            'name' => 'Tchad',
            'slug' => 'tchad',
            'code_iso3' => 'TCD',
            'is_ceeac_member' => true,
            'is_active' => true,
        ]);

        MapLayer::create([
            'title' => 'Stations',
            'code' => 'stations_hits',
            'category' => 'Ressources en eau',
            'geoserver_layer_name' => 'sir_gre_ac:stations',
            'service_type' => 'WMS',
            'is_active' => true,
            'country_scope' => 'global',
            'country_filter_field' => 'country_iso3',
        ]);

        $response = $this->get(route('states.layers.hits', ['slug' => 'tchad']));

        $response->assertOk()
            ->assertJsonPath('data.layers.0.code', 'stations_hits')
            ->assertJsonPath('data.layers.0.hits', 3)
            ->assertJsonPath('data.layers.0.has_data', true);
    }
}
