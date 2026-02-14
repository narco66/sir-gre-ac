<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Hydraulic infrastructures table.
 */
return new class extends Migration
{
    public function up(): void
    {
        $isPgsql = DB::getDriverName() === 'pgsql';

        Schema::create('infrastructures', function (Blueprint $table) use ($isPgsql) {
            $table->id();
            $uuid = $table->uuid('uuid')->unique();
            if ($isPgsql) {
                $uuid->default(DB::raw('uuid_generate_v4()'));
            } else {
                $uuid->nullable();
            }
            $table->string('code', 50)->unique();
            $table->string('name');
            $table->string('type', 30);

            $table->foreignId('country_id')->constrained();
            $table->foreignId('admin_unit_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('basin_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('sub_basin_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('institution_id')->constrained();

            $table->decimal('longitude', 11, 8)->nullable();
            $table->decimal('latitude', 10, 8)->nullable();
            $table->decimal('altitude', 8, 2)->nullable();
            $table->string('geometry_type', 20)->default('POINT');

            $table->decimal('capacity', 15, 2)->nullable();
            $table->string('capacity_unit', 20)->nullable();
            $table->year('year_built')->nullable();
            $table->year('year_commissioned')->nullable();
            $table->string('status', 20)->default('operational');
            $table->string('owner')->nullable();
            $table->string('operator')->nullable();

            $table->text('description')->nullable();
            $table->json('technical_specs')->nullable();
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
        });

        if ($isPgsql) {
            DB::statement("SELECT AddGeometryColumn('infrastructures', 'geom', 4326, 'GEOMETRY', 2)");
            DB::statement("CREATE INDEX infrastructures_geom_idx ON infrastructures USING GIST (geom)");
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('infrastructures');
    }
};
