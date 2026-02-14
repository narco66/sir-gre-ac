<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('geoserver_sources', function (Blueprint $table) {
            $table->id();
            $table->string('country_code', 2);
            $table->string('theme', 50);
            $table->string('workspace', 120)->nullable();
            $table->string('layer_name', 190);
            $table->string('service_type', 20)->default('WFS');
            $table->string('output_format', 40)->default('geojson');
            $table->string('geom_type', 20)->nullable();
            $table->integer('srid')->default(4326);
            $table->string('strategy', 30)->default('FULL_REFRESH');
            $table->string('incremental_field', 100)->nullable();
            $table->unsignedInteger('page_size')->default(500);
            $table->boolean('enabled')->default(true);
            $table->unsignedInteger('priority')->default(100);
            $table->timestamps();

            $table->index(['country_code', 'enabled']);
            $table->index(['theme', 'priority']);
            $table->unique(['country_code', 'workspace', 'layer_name'], 'geoserver_sources_country_layer_unique');
        });

        Schema::create('sync_runs', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->string('country_code', 2);
            $table->string('status', 20)->default('PENDING');
            $table->timestamp('started_at')->nullable();
            $table->timestamp('ended_at')->nullable();
            $table->foreignId('requested_by')->nullable()->constrained('users')->nullOnDelete();
            $table->unsignedInteger('total_layers')->default(0);
            $table->unsignedInteger('done_layers')->default(0);
            $table->unsignedBigInteger('total_features')->default(0);
            $table->unsignedBigInteger('inserted')->default(0);
            $table->unsignedBigInteger('updated')->default(0);
            $table->unsignedBigInteger('skipped')->default(0);
            $table->unsignedBigInteger('deleted')->default(0);
            $table->unsignedInteger('errors_count')->default(0);
            $table->json('logs_json')->nullable();
            $table->timestamps();

            $table->index(['country_code', 'status']);
            $table->index('created_at');
        });

        Schema::create('sync_run_items', function (Blueprint $table) {
            $table->id();
            $table->foreignUuid('sync_run_id')->constrained('sync_runs')->cascadeOnDelete();
            $table->foreignId('geoserver_source_id')->constrained('geoserver_sources')->cascadeOnDelete();
            $table->string('status', 20)->default('PENDING');
            $table->timestamp('started_at')->nullable();
            $table->timestamp('ended_at')->nullable();
            $table->unsignedBigInteger('fetched')->default(0);
            $table->unsignedBigInteger('inserted')->default(0);
            $table->unsignedBigInteger('updated')->default(0);
            $table->unsignedBigInteger('skipped')->default(0);
            $table->unsignedBigInteger('deleted')->default(0);
            $table->json('errors_json')->nullable();
            $table->timestamps();

            $table->unique(['sync_run_id', 'geoserver_source_id'], 'sync_run_items_run_source_unique');
            $table->index(['status', 'started_at']);
        });

        Schema::create('sync_cursors', function (Blueprint $table) {
            $table->id();
            $table->string('country_code', 2);
            $table->foreignId('geoserver_source_id')->constrained('geoserver_sources')->cascadeOnDelete();
            $table->timestamp('last_sync_at')->nullable();
            $table->text('last_cursor')->nullable();
            $table->timestamps();

            $table->unique(['country_code', 'geoserver_source_id'], 'sync_cursors_country_source_unique');
        });

        Schema::create('geoserver_features', function (Blueprint $table) {
            $table->id();
            $table->string('country_code', 2);
            $table->foreignId('geoserver_source_id')->constrained('geoserver_sources')->cascadeOnDelete();
            $table->string('layer_name', 190);
            $table->string('external_id', 255);
            $table->json('properties_json')->nullable();
            $table->string('name')->nullable();
            $table->string('code')->nullable();
            $table->timestamp('feature_updated_at')->nullable();
            $table->json('geometry_json')->nullable();
            $table->text('geometry_wkt')->nullable();
            $table->timestamps();
            $table->softDeletes();

            $table->unique(['country_code', 'layer_name', 'external_id'], 'geoserver_features_identity_unique');
            $table->index(['country_code', 'layer_name']);
            $table->index('feature_updated_at');
        });

        if (DB::getDriverName() === 'pgsql') {
            DB::statement('ALTER TABLE geoserver_features ADD COLUMN geom geometry(Geometry,4326)');
            DB::statement('CREATE INDEX geoserver_features_geom_gix ON geoserver_features USING GIST (geom)');
        }
    }

    public function down(): void
    {
        if (DB::getDriverName() === 'pgsql') {
            DB::statement('DROP INDEX IF EXISTS geoserver_features_geom_gix');
        }

        Schema::dropIfExists('geoserver_features');
        Schema::dropIfExists('sync_cursors');
        Schema::dropIfExists('sync_run_items');
        Schema::dropIfExists('sync_runs');
        Schema::dropIfExists('geoserver_sources');
    }
};
