<?php

namespace Database\Seeders;

use App\Models\Basin;
use Illuminate\Database\Seeder;

/**
 * Seeder pour les bassins hydrographiques majeurs
 */
class BasinsSeeder extends Seeder
{
    public function run(): void
    {
        $basins = [
            [
                'code' => 'CONGO',
                'name' => 'Bassin du Congo',
                'name_en' => 'Congo Basin',
                'description' => 'Deuxième plus grand bassin fluvial au monde, couvrant une grande partie de l\'Afrique Centrale',
                'area_km2' => 3730000,
                'is_transboundary' => true,
                'countries' => ['CD', 'CG', 'CF', 'CM', 'GA', 'AO', 'RW', 'BI'],
            ],
            [
                'code' => 'TCHAD',
                'name' => 'Bassin du Lac Tchad',
                'name_en' => 'Lake Chad Basin',
                'description' => 'Bassin endoréique du Lac Tchad',
                'area_km2' => 2434000,
                'is_transboundary' => true,
                'countries' => ['TD', 'CM', 'CF', 'CD'],
            ],
            [
                'code' => 'OGOOUE',
                'name' => 'Bassin de l\'Ogooué',
                'name_en' => 'Ogooué Basin',
                'description' => 'Principal bassin fluvial du Gabon',
                'area_km2' => 223856,
                'is_transboundary' => true,
                'countries' => ['GA', 'CG', 'CM', 'GQ'],
            ],
            [
                'code' => 'SANAGA',
                'name' => 'Bassin de la Sanaga',
                'name_en' => 'Sanaga Basin',
                'description' => 'Plus long fleuve du Cameroun',
                'area_km2' => 133000,
                'is_transboundary' => false,
                'countries' => ['CM'],
            ],
            [
                'code' => 'CHARI_LOGONE',
                'name' => 'Bassin du Chari-Logone',
                'name_en' => 'Chari-Logone Basin',
                'description' => 'Principaux affluents du Lac Tchad',
                'area_km2' => 600000,
                'is_transboundary' => true,
                'countries' => ['TD', 'CF', 'CM'],
            ],
            [
                'code' => 'KOUILOU_NIARI',
                'name' => 'Bassin du Kouilou-Niari',
                'name_en' => 'Kouilou-Niari Basin',
                'description' => 'Bassin côtier du Congo',
                'area_km2' => 60000,
                'is_transboundary' => false,
                'countries' => ['CG'],
            ],
            [
                'code' => 'NYONG',
                'name' => 'Bassin du Nyong',
                'name_en' => 'Nyong Basin',
                'description' => 'Fleuve côtier du Cameroun',
                'area_km2' => 27800,
                'is_transboundary' => false,
                'countries' => ['CM'],
            ],
            [
                'code' => 'WOURI',
                'name' => 'Bassin du Wouri',
                'name_en' => 'Wouri Basin',
                'description' => 'Fleuve du Cameroun se jetant à Douala',
                'area_km2' => 8250,
                'is_transboundary' => false,
                'countries' => ['CM'],
            ],
            [
                'code' => 'CUANZA',
                'name' => 'Bassin du Cuanza',
                'name_en' => 'Cuanza Basin',
                'description' => 'Plus long fleuve entièrement en Angola',
                'area_km2' => 148000,
                'is_transboundary' => false,
                'countries' => ['AO'],
            ],
            [
                'code' => 'CUNENE',
                'name' => 'Bassin du Cunene',
                'name_en' => 'Cunene Basin',
                'description' => 'Fleuve transfrontalier entre Angola et Namibie',
                'area_km2' => 106500,
                'is_transboundary' => true,
                'countries' => ['AO'],
            ],
        ];

        foreach ($basins as $basin) {
            Basin::updateOrCreate(
                ['code' => $basin['code']],
                $basin
            );
        }

        $this->command->info('Bassins créés avec succès (' . count($basins) . ' bassins).');
    }
}
