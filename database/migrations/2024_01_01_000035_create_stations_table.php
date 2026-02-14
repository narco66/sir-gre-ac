<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Stations table.
 */
return new class extends Migration
{
    public function up(): void
    {
        $isPgsql = DB::getDriverName() === 'pgsql';

        Schema::create('stations', function (Blueprint $table) use ($isPgsql) {
            $table->id();
            $uuid = $table->uuid('uuid')->unique();
            if ($isPgsql) {
                $uuid->default(DB::raw('uuid_generate_v4()'));
            } else {
                $uuid->nullable();
            }
            $table->string('code', 50)->unique();
            $table->string('name');
            $table->string('name_local')->nullable();
            $table->string('type', 30);

            $table->foreignId('country_id')->constrained();
            $table->foreignId('admin_unit_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('basin_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('sub_basin_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('river_segment_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('institution_id')->constrained();

            $table->decimal('longitude', 11, 8)->nullable();
            $table->decimal('latitude', 10, 8)->nullable();
            $table->decimal('altitude', 8, 2)->nullable();
            $table->integer('srid')->default(4326);

            $table->date('start_date')->nullable();
            $table->date('end_date')->nullable();
            $table->string('status', 20)->default('active');
            $table->text('description')->nullable();
            $table->json('metadata')->nullable();
            if (! $isPgsql) {
                $table->text('geom')->nullable();
            }

            $table->timestamps();
            $table->softDeletes();

            $table->index('type');
            $table->index('status');
            $table->index('country_id');
            $table->index('basin_id');
            $table->index('institution_id');
            $table->index(['longitude', 'latitude']);
        });

        if ($isPgsql) {
            DB::statement("SELECT AddGeometryColumn('stations', 'geom', 4326, 'POINT', 2)");
            DB::statement("CREATE INDEX stations_geom_idx ON stations USING GIST (geom)");
            DB::statement("
                CREATE OR REPLACE FUNCTION update_station_geom()
                RETURNS TRIGGER AS $$
                BEGIN
                    IF NEW.longitude IS NOT NULL AND NEW.latitude IS NOT NULL THEN
                        NEW.geom := ST_SetSRID(ST_MakePoint(NEW.longitude, NEW.latitude), NEW.srid);
                    END IF;
                    RETURN NEW;
                END;
                $$ LANGUAGE plpgsql;
            ");
            DB::statement("
                CREATE TRIGGER trigger_update_station_geom
                BEFORE INSERT OR UPDATE OF longitude, latitude, srid ON stations
                FOR EACH ROW EXECUTE FUNCTION update_station_geom();
            ");
        }
    }

    public function down(): void
    {
        if (DB::getDriverName() === 'pgsql') {
            DB::statement("DROP TRIGGER IF EXISTS trigger_update_station_geom ON stations");
            DB::statement("DROP FUNCTION IF EXISTS update_station_geom()");
        }

        Schema::dropIfExists('stations');
    }
};
