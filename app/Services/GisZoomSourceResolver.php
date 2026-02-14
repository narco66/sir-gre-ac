<?php

namespace App\Services;

use App\Models\GisLayer;

class GisZoomSourceResolver
{
    /**
     * @return array{
     *   zoom:int,
     *   source_table:string,
     *   geometry_column:string,
     *   source_filter:?string,
     *   mode:string,
     *   strategy:string,
     *   profile:array<int,array{min_zoom:int,max_zoom:int,source_table:string}>,
     *   matched_rule:array{min_zoom:int,max_zoom:int,source_table:string}
     * }
     */
    public function resolve(GisLayer $layer, int $zoom): array
    {
        $zoom = max(0, min(22, $zoom));

        ['profile' => $profile, 'strategy' => $strategy] = $this->profileForLayer($layer);
        $selected = $this->selectRule($profile, $zoom) ?? [
            'min_zoom' => 0,
            'max_zoom' => 22,
            'source_table' => $layer->source_table,
        ];

        $sourceTable = (string) $selected['source_table'];
        $mode = str_contains($sourceTable, 'mv_gis_') ? 'materialized_view' : 'table';

        $geometryColumn = $mode === 'materialized_view'
            ? 'geom_simplified'
            : (string) ($layer->geometry_column ?: 'geom');

        return [
            'zoom' => $zoom,
            'source_table' => $sourceTable,
            'geometry_column' => $geometryColumn,
            'source_filter' => $layer->source_filter,
            'mode' => $mode,
            'strategy' => $strategy,
            'profile' => $profile,
            'matched_rule' => $selected,
        ];
    }

    /**
     * @return array{
     *   profile:array<int,array{min_zoom:int,max_zoom:int,source_table:string}>,
     *   strategy:string
     * }
     */
    private function profileForLayer(GisLayer $layer): array
    {
        $metadata = $layer->metadata ?? [];
        $configured = $metadata['zoom_sources'] ?? null;

        if (is_array($configured) && !empty($configured)) {
            $normalized = [];
            foreach ($configured as $rule) {
                if (!is_array($rule) || !isset($rule['source_table'])) {
                    continue;
                }
                $min = max(0, (int) ($rule['min_zoom'] ?? 0));
                $max = min(22, (int) ($rule['max_zoom'] ?? 22));
                if ($min > $max) {
                    continue;
                }

                $normalized[] = [
                    'min_zoom' => $min,
                    'max_zoom' => $max,
                    'source_table' => (string) $rule['source_table'],
                ];
            }

            if (!empty($normalized)) {
                usort($normalized, fn (array $a, array $b): int => $a['min_zoom'] <=> $b['min_zoom']);
                return [
                    'profile' => $normalized,
                    'strategy' => 'custom_metadata',
                ];
            }
        }

        return [
            'profile' => $this->defaultProfile($layer),
            'strategy' => 'default_by_source_table',
        ];
    }

    /**
     * @return array<int,array{min_zoom:int,max_zoom:int,source_table:string}>
     */
    private function defaultProfile(GisLayer $layer): array
    {
        $sourceTable = (string) $layer->source_table;

        return match ($sourceTable) {
            'basins' => [
                ['min_zoom' => 0, 'max_zoom' => 6, 'source_table' => 'sirgre_mv.mv_gis_basins_z0_6'],
                ['min_zoom' => 7, 'max_zoom' => 10, 'source_table' => 'sirgre_mv.mv_gis_basins_z7_10'],
                ['min_zoom' => 11, 'max_zoom' => 22, 'source_table' => 'basins'],
            ],
            'river_segments' => [
                ['min_zoom' => 0, 'max_zoom' => 7, 'source_table' => 'sirgre_mv.mv_gis_river_segments_z0_7'],
                ['min_zoom' => 8, 'max_zoom' => 11, 'source_table' => 'sirgre_mv.mv_gis_river_segments_z8_11'],
                ['min_zoom' => 12, 'max_zoom' => 22, 'source_table' => 'river_segments'],
            ],
            'admin_units' => [
                ['min_zoom' => 0, 'max_zoom' => 5, 'source_table' => 'sirgre_mv.mv_gis_admin_units_z0_5'],
                ['min_zoom' => 6, 'max_zoom' => 9, 'source_table' => 'sirgre_mv.mv_gis_admin_units_z6_9'],
                ['min_zoom' => 10, 'max_zoom' => 22, 'source_table' => 'admin_units'],
            ],
            default => [
                ['min_zoom' => 0, 'max_zoom' => 22, 'source_table' => $sourceTable],
            ],
        };
    }

    /**
     * @param  array<int,array{min_zoom:int,max_zoom:int,source_table:string}>  $profile
     * @return array{min_zoom:int,max_zoom:int,source_table:string}|null
     */
    private function selectRule(array $profile, int $zoom): ?array
    {
        foreach ($profile as $rule) {
            if ($zoom >= $rule['min_zoom'] && $zoom <= $rule['max_zoom']) {
                return $rule;
            }
        }

        return null;
    }
}
