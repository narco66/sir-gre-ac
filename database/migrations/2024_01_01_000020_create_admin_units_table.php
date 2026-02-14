<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Table des unités administratives (régions, provinces, communes)
 */
return new class extends Migration
{
    public function up(): void
    {
        $isPgsql = DB::getDriverName() === 'pgsql';

        Schema::create('admin_units', function (Blueprint $table) use ($isPgsql) {
            $table->id();
            $table->foreignId('country_id')->constrained()->cascadeOnDelete();
            $table->foreignId('parent_id')->nullable()->constrained('admin_units')->nullOnDelete();
            $table->string('code', 50)->unique();
            $table->string('name');
            $table->string('name_en')->nullable();
            $table->string('level', 20); // region, province, commune, district
            $table->integer('level_order')->default(1); // 1=pays, 2=région, 3=province, etc.
            $table->decimal('area_km2', 12, 2)->nullable();
            $table->bigInteger('population')->nullable();
            $table->boolean('is_active')->default(true);
            if (! $isPgsql) {
                $table->text('geom')->nullable();
            }
            $table->timestamps();

            // Index
            $table->index('country_id');
            $table->index('parent_id');
            $table->index('level');
            $table->index('level_order');
        });

        // Ajouter la colonne géométrie avec PostGIS
        if ($isPgsql) {
            DB::statement("SELECT AddGeometryColumn('admin_units', 'geom', 4326, 'MULTIPOLYGON', 2)");
            DB::statement("CREATE INDEX admin_units_geom_idx ON admin_units USING GIST (geom)");
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('admin_units');
    }
};
