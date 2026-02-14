<?php

namespace Tests\Feature;

use App\Models\Country;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CountryIndexPageTest extends TestCase
{
    use RefreshDatabase;

    public function test_country_index_page_returns_200(): void
    {
        $this->get(route('states.index'))->assertOk();
    }

    public function test_country_index_lists_active_ceeac_countries(): void
    {
        Country::factory()->create([
            'name' => 'Gabon',
            'slug' => 'gabon',
            'is_active' => true,
            'is_ceeac_member' => true,
        ]);

        Country::factory()->create([
            'name' => 'Test inactive',
            'slug' => 'test-inactive',
            'is_active' => false,
            'is_ceeac_member' => true,
        ]);

        $response = $this->get(route('states.index'));

        $response->assertOk();
        $response->assertSee('Gabon');
        $response->assertDontSee('Test inactive');
    }
}
