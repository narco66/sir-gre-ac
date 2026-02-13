<?php

namespace Database\Seeders;

use App\Models\Institution;
use Illuminate\Database\Seeder;

/**
 * Seeder pour les institutions de base
 */
class InstitutionsSeeder extends Seeder
{
    public function run(): void
    {
        $institutions = [
            // Commission de la CEEAC
            [
                'code' => 'CEEAC',
                'name' => 'Commission de la Communauté Économique des États de l\'Afrique Centrale',
                'short_name' => 'CEEAC',
                'type' => 'commission',
                'country_code' => 'GA',
                'city' => 'Libreville',
                'description' => 'Commission régionale en charge de l\'intégration économique de l\'Afrique Centrale',
                'is_active' => true,
            ],

            // DATI
            [
                'code' => 'DATI',
                'name' => 'Département de l\'Aménagement du Territoire et des Infrastructures',
                'short_name' => 'DATI',
                'type' => 'commission',
                'country_code' => 'GA',
                'city' => 'Libreville',
                'description' => 'Département de la CEEAC en charge de l\'aménagement du territoire',
                'is_active' => true,
            ],

            // Organismes de bassins
            [
                'code' => 'CBLT',
                'name' => 'Commission du Bassin du Lac Tchad',
                'short_name' => 'CBLT',
                'type' => 'basin_org',
                'country_code' => 'TD',
                'city' => 'N\'Djamena',
                'description' => 'Organisme de bassin transfrontalier pour le Lac Tchad',
                'is_active' => true,
            ],
            [
                'code' => 'CICOS',
                'name' => 'Commission Internationale du Bassin Congo-Oubangui-Sangha',
                'short_name' => 'CICOS',
                'type' => 'basin_org',
                'country_code' => 'CG',
                'city' => 'Kinshasa',
                'description' => 'Organisme de bassin pour le Congo-Oubangui-Sangha',
                'is_active' => true,
            ],
        ];

        foreach ($institutions as $institution) {
            Institution::updateOrCreate(
                ['code' => $institution['code']],
                $institution
            );
        }

        $this->command->info('Institutions créées avec succès (' . count($institutions) . ' institutions).');
    }
}
