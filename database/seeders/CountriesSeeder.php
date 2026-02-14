<?php

namespace Database\Seeders;

use App\Models\Country;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class CountriesSeeder extends Seeder
{
    public function run(): void
    {
        $workspace = (string) config('geoserver.workspace', 'sir_gre_ac');

        $countries = [
            ['iso2' => 'AO', 'iso3' => 'AGO', 'num' => '024', 'name' => 'Angola', 'name_en' => 'Angola', 'capital' => 'Luanda', 'bbox' => [11.5, -18.1, 24.1, -4.3]],
            ['iso2' => 'BI', 'iso3' => 'BDI', 'num' => '108', 'name' => 'Burundi', 'name_en' => 'Burundi', 'capital' => 'Gitega', 'bbox' => [28.9, -4.5, 30.9, -2.3]],
            ['iso2' => 'CM', 'iso3' => 'CMR', 'num' => '120', 'name' => 'Cameroun', 'name_en' => 'Cameroon', 'capital' => 'Yaounde', 'bbox' => [8.3, 1.6, 16.2, 13.1]],
            ['iso2' => 'CF', 'iso3' => 'CAF', 'num' => '140', 'name' => 'Republique Centrafricaine', 'name_en' => 'Central African Republic', 'capital' => 'Bangui', 'bbox' => [14.4, 2.2, 27.5, 11.0]],
            ['iso2' => 'TD', 'iso3' => 'TCD', 'num' => '148', 'name' => 'Tchad', 'name_en' => 'Chad', 'capital' => 'N Djamena', 'bbox' => [13.5, 7.4, 24.0, 23.4]],
            ['iso2' => 'CG', 'iso3' => 'COG', 'num' => '178', 'name' => 'Congo', 'name_en' => 'Republic of the Congo', 'capital' => 'Brazzaville', 'bbox' => [11.1, -5.1, 18.7, 3.7]],
            ['iso2' => 'CD', 'iso3' => 'COD', 'num' => '180', 'name' => 'Republique Democratique du Congo', 'name_en' => 'Democratic Republic of the Congo', 'capital' => 'Kinshasa', 'bbox' => [12.2, -13.5, 31.3, 5.4]],
            ['iso2' => 'GQ', 'iso3' => 'GNQ', 'num' => '226', 'name' => 'Guinee Equatoriale', 'name_en' => 'Equatorial Guinea', 'capital' => 'Malabo', 'bbox' => [9.3, 0.9, 11.4, 3.8]],
            ['iso2' => 'GA', 'iso3' => 'GAB', 'num' => '266', 'name' => 'Gabon', 'name_en' => 'Gabon', 'capital' => 'Libreville', 'bbox' => [8.5, -3.9, 14.5, 2.3]],
            ['iso2' => 'RW', 'iso3' => 'RWA', 'num' => '646', 'name' => 'Rwanda', 'name_en' => 'Rwanda', 'capital' => 'Kigali', 'bbox' => [28.8, -2.9, 30.9, -1.0]],
            ['iso2' => 'ST', 'iso3' => 'STP', 'num' => '678', 'name' => 'Sao Tome et Principe', 'name_en' => 'Sao Tome and Principe', 'capital' => 'Sao Tome', 'bbox' => [6.3, -0.1, 7.5, 1.8]],
        ];

        foreach ($countries as $country) {
            $name = $country['name'];
            Country::updateOrCreate(
                ['code_iso2' => $country['iso2']],
                [
                    'code_iso3' => $country['iso3'],
                    'code_numeric' => $country['num'],
                    'name' => $name,
                    'name_en' => $country['name_en'],
                    'slug' => Str::slug($name),
                    'capital' => $country['capital'],
                    'summary' => "Profil hydrique national de {$name} dans le SIR-GRE-AC.",
                    'bbox' => $country['bbox'],
                    'geoserver_workspace' => $workspace,
                    'geoserver_layer_prefix' => strtolower($country['iso2']).'_',
                    'is_ceeac_member' => true,
                    'is_active' => true,
                ]
            );
        }

        $this->command->info('Pays CEEAC seedes avec slug + bbox + parametres GeoServer.');
    }
}
