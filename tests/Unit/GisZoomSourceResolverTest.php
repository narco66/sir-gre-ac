<?php

namespace Tests\Unit;

use App\Models\GisLayer;
use App\Services\GisZoomSourceResolver;
use Tests\TestCase;

class GisZoomSourceResolverTest extends TestCase
{
    public function test_default_profile_for_basins_is_applied(): void
    {
        $layer = new GisLayer([
            'source_table' => 'basins',
            'geometry_column' => 'geom',
        ]);

        $resolver = new GisZoomSourceResolver();
        $resolved = $resolver->resolve($layer, 4);

        $this->assertSame('sirgre_mv.mv_gis_basins_z0_6', $resolved['source_table']);
        $this->assertSame('materialized_view', $resolved['mode']);
    }

    public function test_invalid_custom_profile_falls_back_to_default(): void
    {
        $layer = new GisLayer([
            'source_table' => 'river_segments',
            'geometry_column' => 'geom',
            'metadata' => [
                'zoom_sources' => [
                    ['min_zoom' => 10, 'max_zoom' => 5, 'source_table' => 'bad_range'],
                    ['foo' => 'bar'],
                ],
            ],
        ]);

        $resolver = new GisZoomSourceResolver();
        $resolved = $resolver->resolve($layer, 6);

        $this->assertSame('default_by_source_table', $resolved['strategy']);
        $this->assertSame('sirgre_mv.mv_gis_river_segments_z0_7', $resolved['source_table']);
    }
}
