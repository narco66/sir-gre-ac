<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Table des pays (États membres de la CEEAC)
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('countries', function (Blueprint $table) {
            $table->id();
            $table->string('code_iso2', 2)->unique(); // ISO 3166-1 alpha-2
            $table->string('code_iso3', 3)->unique(); // ISO 3166-1 alpha-3
            $table->string('code_numeric', 3)->nullable(); // ISO 3166-1 numeric
            $table->string('name');
            $table->string('name_en')->nullable();
            $table->string('capital')->nullable();
            $table->boolean('is_ceeac_member')->default(false);
            $table->boolean('is_active')->default(true);
            $table->timestamps();

            $table->index('is_ceeac_member');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('countries');
    }
};
