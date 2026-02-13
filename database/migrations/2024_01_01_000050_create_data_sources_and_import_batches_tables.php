<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Tables des sources de données et lots d'import
 */
return new class extends Migration
{
    public function up(): void
    {
        // ====================================================================
        // SOURCES DE DONNÉES
        // ====================================================================
        Schema::create('data_sources', function (Blueprint $table) {
            $table->id();
            $table->uuid('uuid')->unique()->default(DB::raw('uuid_generate_v4()'));
            $table->foreignId('institution_id')->constrained();
            $table->string('name');
            $table->string('type', 30); // api, file, sftp, manual, portal
            $table->string('endpoint')->nullable(); // URL ou chemin
            $table->string('auth_type', 30)->nullable(); // none, basic, bearer, oauth2, api_key
            $table->text('auth_config_encrypted')->nullable(); // Configuration d'auth chiffrée
            $table->json('config')->nullable(); // Configuration additionnelle
            $table->text('description')->nullable();
            $table->string('status', 20)->default('active'); // active, inactive, error
            $table->timestamp('last_sync_at')->nullable();
            $table->timestamps();
            $table->softDeletes();

            $table->index('institution_id');
            $table->index('type');
            $table->index('status');
        });

        // ====================================================================
        // LOTS D'IMPORT
        // ====================================================================
        Schema::create('import_batches', function (Blueprint $table) {
            $table->id();
            $table->uuid('uuid')->unique()->default(DB::raw('uuid_generate_v4()'));
            $table->foreignId('data_source_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('dataset_id')->constrained();
            $table->foreignId('triggered_by_user_id')->nullable()->constrained('users')->nullOnDelete();

            // Fichier source
            $table->string('original_filename')->nullable();
            $table->string('file_path')->nullable(); // Chemin S3 ou local
            $table->string('file_type', 20)->nullable(); // csv, xlsx, geojson, json, shp
            $table->bigInteger('file_size')->nullable(); // bytes
            $table->string('file_checksum', 64)->nullable(); // SHA-256

            // Configuration d'import
            $table->json('field_mapping')->nullable(); // Mapping des colonnes
            $table->json('import_config')->nullable(); // Options d'import

            // Statut et résultats
            $table->string('status', 20)->default('pending'); // pending, processing, success, partial, failed, cancelled
            $table->timestamp('started_at')->nullable();
            $table->timestamp('completed_at')->nullable();

            // Statistiques
            $table->bigInteger('rows_total')->default(0);
            $table->bigInteger('rows_processed')->default(0);
            $table->bigInteger('rows_inserted')->default(0);
            $table->bigInteger('rows_updated')->default(0);
            $table->bigInteger('rows_skipped')->default(0);
            $table->bigInteger('rows_error')->default(0);

            // Logs et erreurs
            $table->string('log_file_path')->nullable();
            $table->json('error_summary')->nullable();
            $table->text('notes')->nullable();

            $table->timestamps();
            $table->softDeletes();

            // Index
            $table->index('dataset_id');
            $table->index('data_source_id');
            $table->index('status');
            $table->index('started_at');
        });

        // ====================================================================
        // DONNÉES STAGING (raw)
        // ====================================================================
        Schema::create('import_staging', function (Blueprint $table) {
            $table->id();
            $table->foreignId('import_batch_id')->constrained()->cascadeOnDelete();
            $table->integer('row_number');
            $table->json('raw_data'); // Données brutes de la ligne
            $table->json('validated_data')->nullable(); // Données après validation
            $table->string('status', 20)->default('pending'); // pending, valid, invalid, processed
            $table->json('validation_errors')->nullable();
            $table->timestamps();

            $table->index(['import_batch_id', 'row_number']);
            $table->index(['import_batch_id', 'status']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('import_staging');
        Schema::dropIfExists('import_batches');
        Schema::dropIfExists('data_sources');
    }
};
