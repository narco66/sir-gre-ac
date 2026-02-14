<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Dataset and metadata tables.
 */
return new class extends Migration
{
    public function up(): void
    {
        $isPgsql = DB::getDriverName() === 'pgsql';

        Schema::create('datasets', function (Blueprint $table) use ($isPgsql) {
            $table->id();
            $uuid = $table->uuid('uuid')->unique();
            if ($isPgsql) {
                $uuid->default(DB::raw('uuid_generate_v4()'));
            } else {
                $uuid->nullable();
            }
            $table->string('code', 50)->unique();
            $table->string('title');
            $table->text('description')->nullable();
            $table->foreignId('institution_id')->constrained();

            $table->string('classification', 20)->default('shared');
            $table->string('license', 100)->nullable();
            $table->text('access_constraints')->nullable();

            $table->json('spatial_coverage')->nullable();
            $table->date('temporal_coverage_start')->nullable();
            $table->date('temporal_coverage_end')->nullable();

            $table->string('update_frequency', 30)->nullable();
            $table->timestamp('last_updated_at')->nullable();
            $table->string('status', 20)->default('draft');

            $table->decimal('quality_score', 5, 2)->nullable();
            $table->timestamp('quality_assessed_at')->nullable();

            $table->bigInteger('record_count')->default(0);
            $table->bigInteger('download_count')->default(0);
            $table->bigInteger('view_count')->default(0);

            $table->timestamps();
            $table->softDeletes();

            $table->index('classification');
            $table->index('status');
            $table->index('institution_id');
            $table->index('update_frequency');
        });

        if ($isPgsql) {
            Schema::table('datasets', function (Blueprint $table) {
                $table->fullText('title');
                $table->fullText(['title', 'description']);
            });
        }

        Schema::create('dataset_metadata_versions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('dataset_id')->constrained()->cascadeOnDelete();
            $table->integer('version')->default(1);

            $table->string('producer')->nullable();
            $table->text('collection_method')->nullable();
            $table->text('quality_description')->nullable();
            $table->string('language', 10)->default('fr');
            $table->string('character_set', 20)->default('UTF-8');
            $table->string('topic_category')->nullable();
            $table->json('keywords')->nullable();
            $table->text('use_constraints')->nullable();
            $table->string('contact_name')->nullable();
            $table->string('contact_email')->nullable();
            $table->string('contact_phone', 50)->nullable();
            $table->string('checksum', 64)->nullable();
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('published_at')->nullable();
            $table->timestamps();

            $table->unique(['dataset_id', 'version']);
            $table->index('dataset_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('dataset_metadata_versions');
        Schema::dropIfExists('datasets');
    }
};
