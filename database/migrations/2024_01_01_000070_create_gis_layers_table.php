<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Table des couches SIG pour publication GeoServer
 */
return new class extends Migration
{
    public function up(): void
    {
        $isPgsql = DB::getDriverName() === 'pgsql';

        Schema::create('gis_layers', function (Blueprint $table) use ($isPgsql) {
            $table->id();
            $uuid = $table->uuid('uuid')->unique();
            if ($isPgsql) {
                $uuid->default(DB::raw('uuid_generate_v4()'));
            } else {
                $uuid->nullable();
            }
            $table->foreignId('dataset_id')->nullable()->constrained()->nullOnDelete();

            // Identification
            $table->string('code', 50)->unique();
            $table->string('name');
            $table->string('name_en')->nullable();
            $table->text('description')->nullable();

            // Type de géométrie
            $table->string('geometry_type', 30); // POINT, LINESTRING, POLYGON, MULTIPOINT, MULTILINESTRING, MULTIPOLYGON, GEOMETRY

            // Source de données
            $table->string('source_table', 100); // Table PostgreSQL source
            $table->string('geometry_column', 50)->default('geom');
            $table->integer('srid')->default(4326);
            $table->string('source_filter')->nullable(); // Clause WHERE optionnelle

            // Configuration GeoServer
            $table->string('geoserver_workspace')->nullable();
            $table->string('geoserver_store')->nullable();
            $table->string('geoserver_layer_name')->nullable();
            $table->json('style_config')->nullable(); // Configuration SLD ou style

            // Services OGC
            $table->string('wms_url')->nullable();
            $table->string('wfs_url')->nullable();
            $table->string('wcs_url')->nullable();
            $table->boolean('wms_enabled')->default(true);
            $table->boolean('wfs_enabled')->default(true);
            $table->boolean('wcs_enabled')->default(false);

            // Affichage
            $table->integer('min_zoom')->default(0);
            $table->integer('max_zoom')->default(20);
            $table->integer('display_order')->default(100);
            $table->json('legend_config')->nullable();

            // Thématique
            $table->string('category', 50)->nullable(); // basins, stations, admin, infrastructure, etc.
            $table->json('attribute_config')->nullable(); // Configuration des attributs à afficher

            // Accès
            $table->string('classification', 20)->default('public');
            $table->string('status', 20)->default('active'); // active, inactive, pending

            // Métadonnées
            $table->json('metadata')->nullable();
            $table->timestamp('last_synced_at')->nullable();

            $table->timestamps();
            $table->softDeletes();

            $table->index('dataset_id');
            $table->index('geometry_type');
            $table->index('category');
            $table->index('status');
        });

        // ====================================================================
        // STYLES SLD PERSONNALISÉS
        // ====================================================================
        Schema::create('gis_styles', function (Blueprint $table) {
            $table->id();
            $table->string('code', 50)->unique();
            $table->string('name');
            $table->text('description')->nullable();
            $table->string('geometry_type', 30);
            $table->text('sld_content'); // Contenu SLD
            $table->json('preview_config')->nullable();
            $table->boolean('is_default')->default(false);
            $table->boolean('is_active')->default(true);
            $table->timestamps();

            $table->index('geometry_type');
        });

        // Pivot table pour les styles de couches
        Schema::create('gis_layer_style', function (Blueprint $table) {
            $table->id();
            $table->foreignId('gis_layer_id')->constrained()->cascadeOnDelete();
            $table->foreignId('gis_style_id')->constrained()->cascadeOnDelete();
            $table->boolean('is_default')->default(false);
            $table->timestamps();

            $table->unique(['gis_layer_id', 'gis_style_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('gis_layer_style');
        Schema::dropIfExists('gis_styles');
        Schema::dropIfExists('gis_layers');
    }
};
