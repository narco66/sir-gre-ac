<?php

namespace Database\Seeders;

use App\Models\Dataset;
use App\Models\DatasetMetadataVersion;
use App\Models\DatasetQualityScore;
use App\Models\Institution;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class DatasetsSeeder extends Seeder
{
    public function run(): void
    {
        $institutions = Institution::all();
        $users = User::all();

        $topics = [
            'Hydrométrie régionale',
            'Qualité de l\'eau',
            'Stations météo',
            'Niveaux des nappes',
            'Infrastructures hydrauliques',
            'Usage agricole',
            'Risques inondation',
            'Biodiversité aquatique',
            'Précipitations mensuelles',
            'Réseaux de surveillance',
            'Gestion des barrages',
            'Zones protégées',
        ];

        $statuses = ['published', 'in_review', 'draft', 'validated'];
        $classifications = ['public', 'shared', 'sensitive'];
        $frequencies = ['daily', 'weekly', 'monthly', 'quarterly', 'yearly'];

        foreach ($topics as $index => $topic) {
            $institution = $institutions->random();
            $status = $statuses[$index % count($statuses)];
            $classification = $classifications[$index % count($classifications)];

            $dataset = Dataset::updateOrCreate(
                ['code' => sprintf('DS-%03d', $index + 1)],
                [
                    'title' => $topic,
                    'description' => "Dataset sur {$topic} pour le suivi régional.",
                    'institution_id' => $institution->id,
                    'classification' => $classification,
                    'license' => 'CC-BY 4.0',
                    'access_constraints' => $classification === 'public' ? null : 'Accès réservé aux partenaires.',
                    'spatial_coverage' => $institution->country_code ? [$institution->country_code] : ['CEEAC'],
                    'temporal_coverage_start' => now()->subYears(5)->toDateString(),
                    'temporal_coverage_end' => now()->toDateString(),
                    'update_frequency' => $frequencies[$index % count($frequencies)],
                    'last_updated_at' => now()->subDays(rand(1, 30)),
                    'status' => $status,
                    'quality_score' => 70 + ($index % 25),
                    'quality_assessed_at' => now()->subDays(rand(1, 20)),
                    'record_count' => rand(1200, 9000),
                    'download_count' => rand(20, 300),
                    'view_count' => rand(200, 2000),
                ]
            );

            $creator = $users->random();
            $metadata = DatasetMetadataVersion::create([
                'dataset_id' => $dataset->id,
                'version' => 1,
                'producer' => $institution->name,
                'collection_method' => 'Collecte terrain et consolidation régionale.',
                'quality_description' => 'Contrôles automatiques et validation métier.',
                'language' => 'fr',
                'character_set' => 'UTF-8',
                'topic_category' => 'environment',
                'keywords' => ['eau', 'hydrologie', 'ceeac', Str::slug($topic)],
                'use_constraints' => 'Usage institutionnel et open data.',
                'contact_name' => $creator->name,
                'contact_email' => $creator->email,
                'contact_phone' => $creator->phone ?? '+241 00 00 00 00',
                'checksum' => hash('sha256', $dataset->code),
                'created_by' => $creator->id,
                'published_at' => $status === 'published' ? now()->subDays(10) : null,
            ]);

            DatasetQualityScore::create([
                'dataset_id' => $dataset->id,
                'assessed_date' => now()->toDateString(),
                'validity_score' => 85,
                'completeness_score' => 78,
                'consistency_score' => 80,
                'uniqueness_score' => 76,
                'timeliness_score' => 82,
                'spatial_score' => 88,
                'overall_score' => 81,
                'rules_passed' => 18,
                'rules_failed' => 2,
                'critical_issues' => 1,
                'warnings' => 3,
                'summary' => [
                    'notes' => 'Score stable sur les 30 derniers jours.',
                ],
            ]);
        }

        $this->command->info('Datasets, métadonnées et scores qualité créés.');
    }
}
