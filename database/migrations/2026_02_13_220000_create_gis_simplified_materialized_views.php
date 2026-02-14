<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        if (DB::getDriverName() !== 'pgsql') {
            return;
        }

        DB::statement('CREATE SCHEMA IF NOT EXISTS sirgre_mv');

        if ($this->tableExists('basins')) {
            DB::statement(
                'CREATE MATERIALIZED VIEW IF NOT EXISTS sirgre_mv.mv_gis_basins_z0_6 AS
                 SELECT b.*, ST_SimplifyPreserveTopology(b.geom, 0.12) AS geom_simplified
                 FROM basins b
                 WHERE b.geom IS NOT NULL'
            );
            DB::statement(
                'CREATE MATERIALIZED VIEW IF NOT EXISTS sirgre_mv.mv_gis_basins_z7_10 AS
                 SELECT b.*, ST_SimplifyPreserveTopology(b.geom, 0.03) AS geom_simplified
                 FROM basins b
                 WHERE b.geom IS NOT NULL'
            );
            DB::statement('CREATE UNIQUE INDEX IF NOT EXISTS mv_gis_basins_z0_6_id_idx ON sirgre_mv.mv_gis_basins_z0_6 (id)');
            DB::statement('CREATE UNIQUE INDEX IF NOT EXISTS mv_gis_basins_z7_10_id_idx ON sirgre_mv.mv_gis_basins_z7_10 (id)');
            DB::statement('CREATE INDEX IF NOT EXISTS mv_gis_basins_z0_6_geom_gix ON sirgre_mv.mv_gis_basins_z0_6 USING GIST (geom_simplified)');
            DB::statement('CREATE INDEX IF NOT EXISTS mv_gis_basins_z7_10_geom_gix ON sirgre_mv.mv_gis_basins_z7_10 USING GIST (geom_simplified)');
        }

        if ($this->tableExists('river_segments')) {
            DB::statement(
                'CREATE MATERIALIZED VIEW IF NOT EXISTS sirgre_mv.mv_gis_river_segments_z0_7 AS
                 SELECT r.*, ST_SimplifyPreserveTopology(r.geom, 0.06) AS geom_simplified
                 FROM river_segments r
                 WHERE r.geom IS NOT NULL'
            );
            DB::statement(
                'CREATE MATERIALIZED VIEW IF NOT EXISTS sirgre_mv.mv_gis_river_segments_z8_11 AS
                 SELECT r.*, ST_SimplifyPreserveTopology(r.geom, 0.015) AS geom_simplified
                 FROM river_segments r
                 WHERE r.geom IS NOT NULL'
            );
            DB::statement('CREATE UNIQUE INDEX IF NOT EXISTS mv_gis_river_segments_z0_7_id_idx ON sirgre_mv.mv_gis_river_segments_z0_7 (id)');
            DB::statement('CREATE UNIQUE INDEX IF NOT EXISTS mv_gis_river_segments_z8_11_id_idx ON sirgre_mv.mv_gis_river_segments_z8_11 (id)');
            DB::statement('CREATE INDEX IF NOT EXISTS mv_gis_river_segments_z0_7_geom_gix ON sirgre_mv.mv_gis_river_segments_z0_7 USING GIST (geom_simplified)');
            DB::statement('CREATE INDEX IF NOT EXISTS mv_gis_river_segments_z8_11_geom_gix ON sirgre_mv.mv_gis_river_segments_z8_11 USING GIST (geom_simplified)');
        }

        if ($this->tableExists('admin_units')) {
            DB::statement(
                'CREATE MATERIALIZED VIEW IF NOT EXISTS sirgre_mv.mv_gis_admin_units_z0_5 AS
                 SELECT a.*, ST_SimplifyPreserveTopology(a.geom, 0.2) AS geom_simplified
                 FROM admin_units a
                 WHERE a.geom IS NOT NULL'
            );
            DB::statement(
                'CREATE MATERIALIZED VIEW IF NOT EXISTS sirgre_mv.mv_gis_admin_units_z6_9 AS
                 SELECT a.*, ST_SimplifyPreserveTopology(a.geom, 0.05) AS geom_simplified
                 FROM admin_units a
                 WHERE a.geom IS NOT NULL'
            );
            DB::statement('CREATE UNIQUE INDEX IF NOT EXISTS mv_gis_admin_units_z0_5_id_idx ON sirgre_mv.mv_gis_admin_units_z0_5 (id)');
            DB::statement('CREATE UNIQUE INDEX IF NOT EXISTS mv_gis_admin_units_z6_9_id_idx ON sirgre_mv.mv_gis_admin_units_z6_9 (id)');
            DB::statement('CREATE INDEX IF NOT EXISTS mv_gis_admin_units_z0_5_geom_gix ON sirgre_mv.mv_gis_admin_units_z0_5 USING GIST (geom_simplified)');
            DB::statement('CREATE INDEX IF NOT EXISTS mv_gis_admin_units_z6_9_geom_gix ON sirgre_mv.mv_gis_admin_units_z6_9 USING GIST (geom_simplified)');
        }
    }

    public function down(): void
    {
        if (DB::getDriverName() !== 'pgsql') {
            return;
        }

        DB::statement('DROP MATERIALIZED VIEW IF EXISTS sirgre_mv.mv_gis_basins_z0_6');
        DB::statement('DROP MATERIALIZED VIEW IF EXISTS sirgre_mv.mv_gis_basins_z7_10');
        DB::statement('DROP MATERIALIZED VIEW IF EXISTS sirgre_mv.mv_gis_river_segments_z0_7');
        DB::statement('DROP MATERIALIZED VIEW IF EXISTS sirgre_mv.mv_gis_river_segments_z8_11');
        DB::statement('DROP MATERIALIZED VIEW IF EXISTS sirgre_mv.mv_gis_admin_units_z0_5');
        DB::statement('DROP MATERIALIZED VIEW IF EXISTS sirgre_mv.mv_gis_admin_units_z6_9');
    }

    private function tableExists(string $table): bool
    {
        $result = DB::selectOne('SELECT to_regclass(?) AS regclass', ["public.{$table}"]);

        return !empty($result?->regclass);
    }
};
