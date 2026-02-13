<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Tables des unités de mesure et paramètres
 */
return new class extends Migration
{
    public function up(): void
    {
        // ====================================================================
        // UNITÉS DE MESURE
        // ====================================================================
        Schema::create('units', function (Blueprint $table) {
            $table->id();
            $table->string('code', 30)->unique();
            $table->string('name');
            $table->string('symbol', 20);
            $table->string('dimension', 50); // length, volume, flow, concentration, temperature, etc.
            $table->decimal('conversion_factor', 20, 10)->default(1); // Facteur vers unité SI de base
            $table->string('base_unit_code', 30)->nullable(); // Référence à l'unité SI de base
            $table->text('description')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();

            $table->index('dimension');
        });

        // ====================================================================
        // PARAMÈTRES MESURÉS
        // ====================================================================
        Schema::create('parameters', function (Blueprint $table) {
            $table->id();
            $table->string('code', 50)->unique();
            $table->string('name');
            $table->string('name_en')->nullable();
            $table->string('category', 30); // hydrology, quality, climate, groundwater, usage
            $table->foreignId('default_unit_id')->nullable()->constrained('units')->nullOnDelete();
            $table->decimal('min_value', 20, 6)->nullable(); // Valeur physiquement possible min
            $table->decimal('max_value', 20, 6)->nullable(); // Valeur physiquement possible max
            $table->decimal('alert_threshold_low', 20, 6)->nullable();
            $table->decimal('alert_threshold_high', 20, 6)->nullable();
            $table->text('description')->nullable();
            $table->string('measurement_method')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();

            $table->index('category');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('parameters');
        Schema::dropIfExists('units');
    }
};
