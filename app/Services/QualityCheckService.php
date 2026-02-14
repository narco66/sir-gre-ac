<?php

namespace App\Services;

use App\Enums\QualitySeverity;
use App\Models\Dataset;
use App\Models\Measurement;
use App\Models\QualityResult;
use App\Models\QualityRule;
use App\Models\Station;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class QualityCheckService
{
    protected array $results = [];

    public function checkDataset(Dataset $dataset): array
    {
        $this->results = [
            'issues' => [],
            'score' => 100,
            'checks_run' => 0,
            'checks_passed' => 0,
            'checks_failed' => 0,
        ];

        // Charger les règles actives
        $rules = QualityRule::where('is_active', true)
            ->orderBy('category')
            ->get();

        foreach ($rules as $rule) {
            $this->runRule($rule, $dataset);
        }

        // Calculer le score final
        $this->calculateScore();

        // Enregistrer les problèmes
        $this->saveIssues($dataset);

        // Mettre à jour le score du dataset
        $dataset->update([
            'quality_score' => $this->results['score'],
            'quality_assessed_at' => now(),
        ]);

        return $this->results;
    }

    protected function runRule(QualityRule $rule, Dataset $dataset): void
    {
        $this->results['checks_run']++;

        try {
            $method = 'check' . str_replace(' ', '', ucwords(str_replace('_', ' ', $rule->rule_type)));

            if (method_exists($this, $method)) {
                $issues = $this->$method($rule, $dataset);

                if (empty($issues)) {
                    $this->results['checks_passed']++;
                } else {
                    $this->results['checks_failed']++;
                    $this->results['issues'] = array_merge($this->results['issues'], $issues);
                }
            } else {
                Log::warning("Quality rule method not found: {$method}");
            }
        } catch (\Exception $e) {
            Log::error("Quality check failed for rule {$rule->code}: {$e->getMessage()}");
        }
    }

    protected function checkRangeValidity(QualityRule $rule, Dataset $dataset): array
    {
        $issues = [];
        $config = $rule->config ?? [];

        $measurements = Measurement::where('dataset_id', $dataset->id)
            ->with(['parameter', 'station'])
            ->cursor();

        foreach ($measurements as $measurement) {
            $param = $measurement->parameter;
            if (!$param) continue;

            $min = $param->min_value ?? $config['min'] ?? null;
            $max = $param->max_value ?? $config['max'] ?? null;

            if ($min !== null && $measurement->value < $min) {
                $issues[] = [
                    'rule' => $rule,
                    'severity' => $rule->severity,
                    'message' => "Valeur {$measurement->value} inférieure au minimum {$min} pour {$param->name}",
                    'entity_type' => 'measurement',
                    'entity_id' => $measurement->id,
                    'details' => [
                        'value' => $measurement->value,
                        'min' => $min,
                        'parameter' => $param->name,
                        'station' => $measurement->station?->name,
                    ],
                ];
            }

            if ($max !== null && $measurement->value > $max) {
                $issues[] = [
                    'rule' => $rule,
                    'severity' => $rule->severity,
                    'message' => "Valeur {$measurement->value} supérieure au maximum {$max} pour {$param->name}",
                    'entity_type' => 'measurement',
                    'entity_id' => $measurement->id,
                    'details' => [
                        'value' => $measurement->value,
                        'max' => $max,
                        'parameter' => $param->name,
                        'station' => $measurement->station?->name,
                    ],
                ];
            }
        }

        return $issues;
    }

    protected function checkMissingValues(QualityRule $rule, Dataset $dataset): array
    {
        $issues = [];

        $nullCount = Measurement::where('dataset_id', $dataset->id)
            ->whereNull('value')
            ->count();

        if ($nullCount > 0) {
            $issues[] = [
                'rule' => $rule,
                'severity' => $rule->severity,
                'message' => "{$nullCount} mesures avec des valeurs manquantes",
                'entity_type' => 'dataset',
                'entity_id' => $dataset->id,
                'details' => ['null_count' => $nullCount],
            ];
        }

        return $issues;
    }

    protected function checkTemporalCompleteness(QualityRule $rule, Dataset $dataset): array
    {
        $issues = [];
        $config = $rule->config ?? [];
        $gapThreshold = $config['gap_threshold_hours'] ?? 24;

        $stations = $dataset->stations()->get();

        foreach ($stations as $station) {
            $measurements = Measurement::where('dataset_id', $dataset->id)
                ->where('station_id', $station->id)
                ->orderBy('measured_at')
                ->pluck('measured_at');

            if ($measurements->count() < 2) continue;

            for ($i = 1; $i < $measurements->count(); $i++) {
                $prev = $measurements[$i - 1];
                $curr = $measurements[$i];
                $gap = $curr->diffInHours($prev);

                if ($gap > $gapThreshold) {
                    $issues[] = [
                        'rule' => $rule,
                        'severity' => QualitySeverity::WARNING,
                        'message' => "Lacune de {$gap}h entre {$prev->format('d/m/Y')} et {$curr->format('d/m/Y')} à {$station->name}",
                        'entity_type' => 'station',
                        'entity_id' => $station->id,
                        'details' => [
                            'station' => $station->name,
                            'gap_hours' => $gap,
                            'from' => $prev->toIso8601String(),
                            'to' => $curr->toIso8601String(),
                        ],
                    ];
                }
            }
        }

        return $issues;
    }

    protected function checkDuplicates(QualityRule $rule, Dataset $dataset): array
    {
        $issues = [];

        $duplicates = Measurement::where('dataset_id', $dataset->id)
            ->select('station_id', 'parameter_id', 'measured_at', DB::raw('COUNT(*) as count'))
            ->groupBy('station_id', 'parameter_id', 'measured_at')
            ->having(DB::raw('COUNT(*)'), '>', 1)
            ->get();

        foreach ($duplicates as $dup) {
            $issues[] = [
                'rule' => $rule,
                'severity' => $rule->severity,
                'message' => "{$dup->count} mesures dupliquées pour la même station/paramètre/date",
                'entity_type' => 'measurement',
                'entity_id' => null,
                'details' => [
                    'station_id' => $dup->station_id,
                    'parameter_id' => $dup->parameter_id,
                    'measured_at' => $dup->measured_at,
                    'count' => $dup->count,
                ],
            ];
        }

        return $issues;
    }

    protected function checkOutliers(QualityRule $rule, Dataset $dataset): array
    {
        $issues = [];
        $config = $rule->config ?? [];
        $stdDevThreshold = $config['std_dev_threshold'] ?? 3;

        // Grouper par paramètre et station pour calculer les statistiques
        $stats = Measurement::where('dataset_id', $dataset->id)
            ->select(
                'station_id',
                'parameter_id',
                DB::raw('AVG(value) as mean'),
                DB::raw('STDDEV(value) as std_dev')
            )
            ->groupBy('station_id', 'parameter_id')
            ->having(DB::raw('STDDEV(value)'), '>', 0)
            ->get()
            ->keyBy(fn($s) => "{$s->station_id}_{$s->parameter_id}");

        $measurements = Measurement::where('dataset_id', $dataset->id)
            ->with(['parameter', 'station'])
            ->cursor();

        foreach ($measurements as $measurement) {
            $key = "{$measurement->station_id}_{$measurement->parameter_id}";

            if (!isset($stats[$key])) continue;

            $stat = $stats[$key];
            $zScore = abs(($measurement->value - $stat->mean) / $stat->std_dev);

            if ($zScore > $stdDevThreshold) {
                $issues[] = [
                    'rule' => $rule,
                    'severity' => QualitySeverity::WARNING,
                    'message' => "Valeur aberrante détectée (z-score: " . number_format($zScore, 2) . ")",
                    'entity_type' => 'measurement',
                    'entity_id' => $measurement->id,
                    'details' => [
                        'value' => $measurement->value,
                        'mean' => $stat->mean,
                        'std_dev' => $stat->std_dev,
                        'z_score' => $zScore,
                        'station' => $measurement->station?->name,
                        'parameter' => $measurement->parameter?->name,
                    ],
                ];
            }
        }

        return $issues;
    }

    protected function checkSpatialValidity(QualityRule $rule, Dataset $dataset): array
    {
        $issues = [];

        $stationsWithoutCoords = Station::whereHas('measurements', function ($q) use ($dataset) {
            $q->where('dataset_id', $dataset->id);
        })->where(function ($q) {
            $q->whereNull('latitude')
              ->orWhereNull('longitude');
        })->get();

        foreach ($stationsWithoutCoords as $station) {
            $issues[] = [
                'rule' => $rule,
                'severity' => $rule->severity,
                'message' => "Station {$station->name} sans coordonnées géographiques",
                'entity_type' => 'station',
                'entity_id' => $station->id,
                'details' => [
                    'station_code' => $station->code,
                    'station_name' => $station->name,
                ],
            ];
        }

        // Vérifier les coordonnées hors zone Afrique Centrale
        $stationsOutOfBounds = Station::whereHas('measurements', function ($q) use ($dataset) {
            $q->where('dataset_id', $dataset->id);
        })->where(function ($q) {
            $q->where('latitude', '<', -15)
              ->orWhere('latitude', '>', 25)
              ->orWhere('longitude', '<', -20)
              ->orWhere('longitude', '>', 35);
        })->get();

        foreach ($stationsOutOfBounds as $station) {
            $issues[] = [
                'rule' => $rule,
                'severity' => QualitySeverity::WARNING,
                'message' => "Station {$station->name} hors zone Afrique Centrale",
                'entity_type' => 'station',
                'entity_id' => $station->id,
                'details' => [
                    'station_code' => $station->code,
                    'latitude' => $station->latitude,
                    'longitude' => $station->longitude,
                ],
            ];
        }

        return $issues;
    }

    protected function checkTimeliness(QualityRule $rule, Dataset $dataset): array
    {
        $issues = [];
        $config = $rule->config ?? [];
        $maxAgeDays = $config['max_age_days'] ?? 30;

        $latestMeasurement = Measurement::where('dataset_id', $dataset->id)
            ->max('measured_at');

        if ($latestMeasurement) {
            $age = now()->diffInDays($latestMeasurement);

            if ($age > $maxAgeDays) {
                $issues[] = [
                    'rule' => $rule,
                    'severity' => $rule->severity,
                    'message' => "Dernière mesure datant de {$age} jours (seuil: {$maxAgeDays} jours)",
                    'entity_type' => 'dataset',
                    'entity_id' => $dataset->id,
                    'details' => [
                        'last_measurement' => $latestMeasurement,
                        'age_days' => $age,
                        'threshold_days' => $maxAgeDays,
                    ],
                ];
            }
        }

        return $issues;
    }

    protected function calculateScore(): void
    {
        $issues = $this->results['issues'];

        if (empty($issues)) {
            $this->results['score'] = 100;
            return;
        }

        // Pondération par sévérité
        $penalties = [
            'critical' => 10,
            'warning' => 3,
            'info' => 1,
        ];

        $totalPenalty = 0;
        foreach ($issues as $issue) {
            $severity = $issue['severity'] instanceof QualitySeverity
                ? $issue['severity']->value
                : ($issue['severity'] ?? 'warning');

            $totalPenalty += $penalties[$severity] ?? 3;
        }

        // Limiter le score entre 0 et 100
        $this->results['score'] = max(0, min(100, 100 - $totalPenalty));
    }

    protected function saveIssues(Dataset $dataset): void
    {
        // Supprimer les anciens problèmes
        QualityResult::where('dataset_id', $dataset->id)
            ->where('passed', false)
            ->delete();

        // Enregistrer les nouveaux
        foreach ($this->results['issues'] as $issue) {
            $severity = $issue['severity'] instanceof QualitySeverity
                ? $issue['severity']->value
                : ($issue['severity'] ?? 'warning');

            QualityResult::create([
                'dataset_id' => $dataset->id,
                'quality_rule_id' => $issue['rule']->id ?? null,
                'target_type' => $issue['entity_type'] ?? null,
                'target_id' => $issue['entity_id'] ?? null,
                'passed' => false,
                'score' => null,
                'details' => array_merge($issue['details'] ?? [], [
                    'severity' => $severity,
                    'message' => $issue['message'] ?? null,
                ]),
                'affected_records' => 1,
                'executed_by' => auth()->id(),
                'executed_at' => now(),
            ]);
        }
    }

    public function checkMeasurement(Measurement $measurement): array
    {
        $issues = [];

        // Vérifier la validité de la valeur
        $param = $measurement->parameter;
        if ($param) {
            if ($param->min_value !== null && $measurement->value < $param->min_value) {
                $issues[] = [
                    'type' => 'range',
                    'message' => "Valeur inférieure au minimum ({$param->min_value})",
                ];
            }
            if ($param->max_value !== null && $measurement->value > $param->max_value) {
                $issues[] = [
                    'type' => 'range',
                    'message' => "Valeur supérieure au maximum ({$param->max_value})",
                ];
            }
        }

        // Vérifier les doublons
        $duplicateExists = Measurement::where('station_id', $measurement->station_id)
            ->where('parameter_id', $measurement->parameter_id)
            ->where('measured_at', $measurement->measured_at)
            ->where('id', '!=', $measurement->id)
            ->exists();

        if ($duplicateExists) {
            $issues[] = [
                'type' => 'duplicate',
                'message' => 'Une mesure identique existe déjà',
            ];
        }

        return $issues;
    }
}
