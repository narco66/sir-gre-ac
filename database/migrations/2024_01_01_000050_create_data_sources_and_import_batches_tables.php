<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Data sources and import batches tables.
 */
return new class extends Migration
{
    public function up(): void
    {
        $isPgsql = DB::getDriverName() === 'pgsql';

        Schema::create('data_sources', function (Blueprint $table) use ($isPgsql) {
            $table->id();
            $uuid = $table->uuid('uuid')->unique();
            if ($isPgsql) {
                $uuid->default(DB::raw('uuid_generate_v4()'));
            } else {
                $uuid->nullable();
            }
            $table->foreignId('institution_id')->constrained();
            $table->string('name');
            $table->string('type', 30);
            $table->string('endpoint')->nullable();
            $table->string('auth_type', 30)->nullable();
            $table->text('auth_config_encrypted')->nullable();
            $table->json('config')->nullable();
            $table->text('description')->nullable();
            $table->string('status', 20)->default('active');
            $table->timestamp('last_sync_at')->nullable();
            $table->timestamps();
            $table->softDeletes();

            $table->index('institution_id');
            $table->index('type');
            $table->index('status');
        });

        Schema::create('import_batches', function (Blueprint $table) use ($isPgsql) {
            $table->id();
            $uuid = $table->uuid('uuid')->unique();
            if ($isPgsql) {
                $uuid->default(DB::raw('uuid_generate_v4()'));
            } else {
                $uuid->nullable();
            }
            $table->foreignId('data_source_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('dataset_id')->constrained();
            $table->foreignId('triggered_by_user_id')->nullable()->constrained('users')->nullOnDelete();

            $table->string('original_filename')->nullable();
            $table->string('file_path')->nullable();
            $table->string('file_type', 20)->nullable();
            $table->bigInteger('file_size')->nullable();
            $table->string('file_checksum', 64)->nullable();

            $table->json('field_mapping')->nullable();
            $table->json('import_config')->nullable();

            $table->string('status', 20)->default('pending');
            $table->timestamp('started_at')->nullable();
            $table->timestamp('completed_at')->nullable();

            $table->bigInteger('rows_total')->default(0);
            $table->bigInteger('rows_processed')->default(0);
            $table->bigInteger('rows_inserted')->default(0);
            $table->bigInteger('rows_updated')->default(0);
            $table->bigInteger('rows_skipped')->default(0);
            $table->bigInteger('rows_error')->default(0);

            $table->string('log_file_path')->nullable();
            $table->json('error_summary')->nullable();
            $table->text('notes')->nullable();

            $table->timestamps();
            $table->softDeletes();

            $table->index('dataset_id');
            $table->index('data_source_id');
            $table->index('status');
            $table->index('started_at');
        });

        Schema::create('import_staging', function (Blueprint $table) {
            $table->id();
            $table->foreignId('import_batch_id')->constrained()->cascadeOnDelete();
            $table->integer('row_number');
            $table->json('raw_data');
            $table->json('validated_data')->nullable();
            $table->string('status', 20)->default('pending');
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
