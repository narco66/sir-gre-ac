<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Tables des bassins hydrographiques, sous-bassins et tronçons
 */
return new class extends Migration
{
    public function up(): void
    {
        $isPgsql = DB::getDriverName() === 'pgsql';

        // ====================================================================
        // BASSINS PRINCIPAUX
        // ====================================================================
        Schema::create('basins', function (Blueprint $table) use ($isPgsql) {
            $table->id();
            $table->string('code', 50)->unique();
            $table->string('name');
            $table->string('name_en')->nullable();
            $table->text('description')->nullable();
            $table->decimal('area_km2', 14, 2)->nullable();
            $table->boolean('is_transboundary')->default(false);
            $table->json('countries')->nullable(); // Liste des codes pays
            $table->boolean('is_active')->default(true);
            if (! $isPgsql) {
                $table->text('geom')->nullable();
            }
            $table->timestamps();

            $table->index('is_transboundary');
        });

        // Ajouter la colonne géométrie
        if ($isPgsql) {
            DB::statement("SELECT AddGeometryColumn('basins', 'geom', 4326, 'MULTIPOLYGON', 2)");
            DB::statement("CREATE INDEX basins_geom_idx ON basins USING GIST (geom)");
        }

        // ====================================================================
        // SOUS-BASSINS
        // ====================================================================
        Schema::create('sub_basins', function (Blueprint $table) use ($isPgsql) {
            $table->id();
            $table->foreignId('basin_id')->constrained()->cascadeOnDelete();
            $table->string('code', 50)->unique();
            $table->string('name');
            $table->string('name_en')->nullable();
            $table->text('description')->nullable();
            $table->decimal('area_km2', 12, 2)->nullable();
            $table->boolean('is_active')->default(true);
            if (! $isPgsql) {
                $table->text('geom')->nullable();
            }
            $table->timestamps();

            $table->index('basin_id');
        });

        if ($isPgsql) {
            DB::statement("SELECT AddGeometryColumn('sub_basins', 'geom', 4326, 'MULTIPOLYGON', 2)");
            DB::statement("CREATE INDEX sub_basins_geom_idx ON sub_basins USING GIST (geom)");
        }

        // ====================================================================
        // TRONÇONS HYDROGRAPHIQUES (cours d'eau)
        // ====================================================================
        Schema::create('river_segments', function (Blueprint $table) use ($isPgsql) {
            $table->id();
            $table->foreignId('sub_basin_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('basin_id')->nullable()->constrained()->nullOnDelete();
            $table->string('code', 50)->unique();
            $table->string('name');
            $table->string('name_en')->nullable();
            $table->string('type', 30)->nullable(); // river, stream, canal, lake_outlet
            $table->decimal('length_km', 10, 2)->nullable();
            $table->integer('strahler_order')->nullable(); // Ordre de Strahler
            $table->boolean('is_active')->default(true);
            if (! $isPgsql) {
                $table->text('geom')->nullable();
            }
            $table->timestamps();

            $table->index('basin_id');
            $table->index('sub_basin_id');
            $table->index('type');
        });

        if ($isPgsql) {
            DB::statement("SELECT AddGeometryColumn('river_segments', 'geom', 4326, 'MULTILINESTRING', 2)");
            DB::statement("CREATE INDEX river_segments_geom_idx ON river_segments USING GIST (geom)");
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('river_segments');
        Schema::dropIfExists('sub_basins');
        Schema::dropIfExists('basins');
    }
};
