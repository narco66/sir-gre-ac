<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('map_layers', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('code', 80)->unique();
            $table->string('category', 80);
            $table->string('geoserver_layer_name');
            $table->string('service_type', 10)->default('WMS');
            $table->string('style')->nullable();
            $table->boolean('is_active')->default(true);
            $table->unsignedTinyInteger('min_zoom')->nullable();
            $table->unsignedTinyInteger('max_zoom')->nullable();
            $table->string('country_scope', 20)->nullable();
            $table->string('country_filter_field', 80)->nullable();
            $table->decimal('opacity', 4, 2)->default(1.00);
            $table->unsignedInteger('display_order')->default(100);
            $table->json('metadata')->nullable();
            $table->timestamps();

            $table->index(['category', 'is_active']);
        });

        Schema::create('country_layers', function (Blueprint $table) {
            $table->id();
            $table->foreignId('country_id')->constrained()->cascadeOnDelete();
            $table->foreignId('map_layer_id')->constrained()->cascadeOnDelete();
            $table->timestamps();

            $table->unique(['country_id', 'map_layer_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('country_layers');
        Schema::dropIfExists('map_layers');
    }
};
