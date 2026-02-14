<?php

namespace Tests\Feature;

use App\Models\Country;
use Database\Seeders\CountriesSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CountriesSeederTest extends TestCase
{
    use RefreshDatabase;

    public function test_countries_seeder_creates_ceeac_member_countries_with_slug(): void
    {
        $this->seed(CountriesSeeder::class);

        $this->assertGreaterThanOrEqual(11, Country::query()->where('is_ceeac_member', true)->count());
        $this->assertNotNull(Country::query()->where('code_iso2', 'GA')->value('slug'));
        $this->assertSame('gabon', Country::query()->where('code_iso2', 'GA')->value('slug'));
    }
}
