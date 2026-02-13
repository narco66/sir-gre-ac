<?php

namespace Database\Seeders;

use App\Models\Country;
use Illuminate\Database\Seeder;

/**
 * Seeder pour les pays (États membres CEEAC)
 */
class CountriesSeeder extends Seeder
{
    public function run(): void
    {
        $countries = [
            // États membres de la CEEAC
            [
                'code_iso2' => 'AO',
                'code_iso3' => 'AGO',
                'code_numeric' => '024',
                'name' => 'Angola',
                'name_en' => 'Angola',
                'capital' => 'Luanda',
                'is_ceeac_member' => true,
            ],
            [
                'code_iso2' => 'BI',
                'code_iso3' => 'BDI',
                'code_numeric' => '108',
                'name' => 'Burundi',
                'name_en' => 'Burundi',
                'capital' => 'Gitega',
                'is_ceeac_member' => true,
            ],
            [
                'code_iso2' => 'CM',
                'code_iso3' => 'CMR',
                'code_numeric' => '120',
                'name' => 'Cameroun',
                'name_en' => 'Cameroon',
                'capital' => 'Yaoundé',
                'is_ceeac_member' => true,
            ],
            [
                'code_iso2' => 'CF',
                'code_iso3' => 'CAF',
                'code_numeric' => '140',
                'name' => 'République Centrafricaine',
                'name_en' => 'Central African Republic',
                'capital' => 'Bangui',
                'is_ceeac_member' => true,
            ],
            [
                'code_iso2' => 'TD',
                'code_iso3' => 'TCD',
                'code_numeric' => '148',
                'name' => 'Tchad',
                'name_en' => 'Chad',
                'capital' => 'N\'Djamena',
                'is_ceeac_member' => true,
            ],
            [
                'code_iso2' => 'CG',
                'code_iso3' => 'COG',
                'code_numeric' => '178',
                'name' => 'Congo',
                'name_en' => 'Republic of the Congo',
                'capital' => 'Brazzaville',
                'is_ceeac_member' => true,
            ],
            [
                'code_iso2' => 'CD',
                'code_iso3' => 'COD',
                'code_numeric' => '180',
                'name' => 'République Démocratique du Congo',
                'name_en' => 'Democratic Republic of the Congo',
                'capital' => 'Kinshasa',
                'is_ceeac_member' => true,
            ],
            [
                'code_iso2' => 'GQ',
                'code_iso3' => 'GNQ',
                'code_numeric' => '226',
                'name' => 'Guinée Équatoriale',
                'name_en' => 'Equatorial Guinea',
                'capital' => 'Malabo',
                'is_ceeac_member' => true,
            ],
            [
                'code_iso2' => 'GA',
                'code_iso3' => 'GAB',
                'code_numeric' => '266',
                'name' => 'Gabon',
                'name_en' => 'Gabon',
                'capital' => 'Libreville',
                'is_ceeac_member' => true,
            ],
            [
                'code_iso2' => 'RW',
                'code_iso3' => 'RWA',
                'code_numeric' => '646',
                'name' => 'Rwanda',
                'name_en' => 'Rwanda',
                'capital' => 'Kigali',
                'is_ceeac_member' => true,
            ],
            [
                'code_iso2' => 'ST',
                'code_iso3' => 'STP',
                'code_numeric' => '678',
                'name' => 'São Tomé-et-Príncipe',
                'name_en' => 'Sao Tome and Principe',
                'capital' => 'São Tomé',
                'is_ceeac_member' => true,
            ],
        ];

        foreach ($countries as $country) {
            Country::updateOrCreate(
                ['code_iso2' => $country['code_iso2']],
                $country
            );
        }

        $this->command->info('Pays CEEAC créés avec succès (' . count($countries) . ' pays).');
    }
}
