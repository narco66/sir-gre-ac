<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Table des infrastructures hydrauliques
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('infrastructures', function (Blueprint $table) {
            $table->id();
            $table->uuid('uuid')->unique()->default(DB::raw('uuid_generate_v4()'));
            $table->string('code', 50)->unique();
            $table->string('name');
            $table->string('type', 30); // dam, reservoir, hydropower, pumping_station, treatment_plant, intake, canal, irrigation, borehole, spring, other

            // Relations géographiques
            $table->foreignId('country_id')->constrained();
            $table->foreignId('admin_unit_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('basin_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('sub_basin_id')->nullable()->constrained()->nullOnDelete();

            // Institution propriétaire/gestionnaire
            $table->foreignId('institution_id')->constrained();

            // Coordonnées (pour les infrastructures ponctuelles)
            $table->decimal('longitude', 11, 8)->nullable();
            $table->decimal('latitude', 10, 8)->nullable();
            $table->decimal('altitude', 8, 2)->nullable();
            $table->string('geometry_type', 20)->default('POINT'); // POINT, LINESTRING, POLYGON

            // Caractéristiques techniques
            $table->decimal('capacity', 15, 2)->nullable(); // Capacité (m³, MW, m³/s selon type)
            $table->string('capacity_unit', 20)->nullable();
            $table->year('year_built')->nullable();
            $table->year('year_commissioned')->nullable();
            $table->string('status', 20)->default('operational'); // operational, under_construction, planned, decommissioned, unknown
            $table->string('owner')->nullable();
            $table->string('operator')->nullable();

            $table->text('description')->nullable();
            $table->json('technical_specs')->nullable(); // Spécifications techniques additionnelles
            $table->json('metadata')->nullable();

            $table->timestamps();
            $table->softDeletes();

            // Index
            $table->index('type');
            $table->index('status');
            $table->index('country_id');
            $table->index('basin_id');
            $table->index('institution_id');
        });

        // Géométrie générique (peut être point, ligne ou polygone)
        DB::statement("SELECT AddGeometryColumn('infrastructures', 'geom', 4326, 'GEOMETRY', 2)");
        DB::statement("CREATE INDEX infrastructures_geom_idx ON infrastructures USING GIST (geom)");
    }

    public function down(): void
    {
        Schema::dropIfExists('infrastructures');
    }
};
