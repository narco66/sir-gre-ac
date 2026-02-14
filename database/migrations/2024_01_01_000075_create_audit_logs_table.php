<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Immutable audit log table.
 */
return new class extends Migration
{
    public function up(): void
    {
        $isPgsql = DB::getDriverName() === 'pgsql';

        Schema::create('audit_logs', function (Blueprint $table) use ($isPgsql) {
            $table->id();
            $uuid = $table->uuid('uuid')->unique();
            if ($isPgsql) {
                $uuid->default(DB::raw('uuid_generate_v4()'));
            } else {
                $uuid->nullable();
            }

            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $table->string('user_email')->nullable();
            $table->foreignId('institution_id')->nullable();

            $table->string('action', 50);
            $table->string('action_category', 30)->nullable();

            $table->string('auditable_type')->nullable();
            $table->unsignedBigInteger('auditable_id')->nullable();

            $table->json('before')->nullable();
            $table->json('after')->nullable();
            $table->json('metadata')->nullable();

            $table->string('request_id', 50)->nullable();
            $table->string('ip_address', 45)->nullable();
            $table->text('user_agent')->nullable();
            $table->string('url', 500)->nullable();
            $table->string('method', 10)->nullable();

            $table->string('checksum', 64)->nullable();
            $table->timestampTz('performed_at')->useCurrent();

            $table->timestamps();

            $table->index('user_id');
            $table->index('action');
            $table->index('action_category');
            $table->index(['auditable_type', 'auditable_id']);
            $table->index('performed_at');
            $table->index('request_id');
            $table->index('institution_id');
        });

        if ($isPgsql) {
            DB::statement('CREATE INDEX audit_logs_performed_at_brin_idx ON audit_logs USING BRIN (performed_at)');
            DB::statement("
                CREATE OR REPLACE FUNCTION prevent_audit_log_modification()
                RETURNS TRIGGER AS $$
                BEGIN
                    RAISE EXCEPTION 'Audit logs are immutable';
                    RETURN NULL;
                END;
                $$ LANGUAGE plpgsql;
            ");
            DB::statement("
                CREATE TRIGGER protect_audit_logs_update
                BEFORE UPDATE ON audit_logs
                FOR EACH ROW EXECUTE FUNCTION prevent_audit_log_modification();
            ");
            DB::statement("
                CREATE TRIGGER protect_audit_logs_delete
                BEFORE DELETE ON audit_logs
                FOR EACH ROW EXECUTE FUNCTION prevent_audit_log_modification();
            ");
        }
    }

    public function down(): void
    {
        if (DB::getDriverName() === 'pgsql') {
            DB::statement('DROP TRIGGER IF EXISTS protect_audit_logs_delete ON audit_logs');
            DB::statement('DROP TRIGGER IF EXISTS protect_audit_logs_update ON audit_logs');
            DB::statement('DROP FUNCTION IF EXISTS prevent_audit_log_modification()');
        }

        Schema::dropIfExists('audit_logs');
    }
};
