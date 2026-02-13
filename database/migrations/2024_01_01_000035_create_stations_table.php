<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Table des stations de mesure
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('stations', function (Blueprint $table) {
            $table->id();
            $table->uuid('uuid')->unique()->default(DB::raw('uuid_generate_v4()'));
            $table->string('code', 50)->unique(); // Code unique régional
            $table->string('name');
            $table->string('name_local')->nullable(); // Nom local
            $table->string('type', 30); // hydrometric, pluviometric, quality, piezometric, meteorological, limnimetric, multi

            // Relations géographiques
            $table->foreignId('country_id')->constrained();
            $table->foreignId('admin_unit_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('basin_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('sub_basin_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('river_segment_id')->nullable()->constrained()->nullOnDelete();

            // Institution propriétaire
            $table->foreignId('institution_id')->constrained();

            // Coordonnées
            $table->decimal('longitude', 11, 8)->nullable();
            $table->decimal('latitude', 10, 8)->nullable();
            $table->decimal('altitude', 8, 2)->nullable(); // mètres
            $table->integer('srid')->default(4326);

            // Caractéristiques
            $table->date('start_date')->nullable(); // Date de mise en service
            $table->date('end_date')->nullable(); // Date de fermeture
            $table->string('status', 20)->default('active'); // active, inactive, abandoned, unknown
            $table->text('description')->nullable();
            $table->json('metadata')->nullable(); // Métadonnées additionnelles

            // Audit
            $table->timestamps();
            $table->softDeletes();

            // Index
            $table->index('type');
            $table->index('status');
            $table->index('country_id');
            $table->index('basin_id');
            $table->index('institution_id');
            $table->index(['longitude', 'latitude']);
        });

        // Ajouter la colonne géométrie POINT avec PostGIS
        DB::statement("SELECT AddGeometryColumn('stations', 'geom', 4326, 'POINT', 2)");
        DB::statement("CREATE INDEX stations_geom_idx ON stations USING GIST (geom)");

        // Trigger pour synchroniser geom avec longitude/latitude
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

    public function down(): void
    {
        DB::statement("DROP TRIGGER IF EXISTS trigger_update_station_geom ON stations");
        DB::statement("DROP FUNCTION IF EXISTS update_station_geom()");
        Schema::dropIfExists('stations');
    }
};
