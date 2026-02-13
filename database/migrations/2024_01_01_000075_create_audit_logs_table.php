<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Table du journal d'audit (immuable)
 * Traçabilité complète de toutes les actions
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('audit_logs', function (Blueprint $table) {
            $table->id();
            $table->uuid('uuid')->unique()->default(DB::raw('uuid_generate_v4()'));

            // Acteur
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $table->string('user_email')->nullable(); // Backup si user supprimé
            $table->foreignId('institution_id')->nullable();

            // Action
            $table->string('action', 50); // create, update, delete, login, logout, import, export, validate, publish, etc.
            $table->string('action_category', 30)->nullable(); // auth, data, workflow, admin, api

            // Objet de l'action (polymorphique)
            $table->string('auditable_type')->nullable();
            $table->unsignedBigInteger('auditable_id')->nullable();

            // Données avant/après (pour update/delete)
            $table->json('before')->nullable();
            $table->json('after')->nullable();
            $table->json('metadata')->nullable(); // Métadonnées additionnelles

            // Contexte de la requête
            $table->string('request_id', 50)->nullable(); // ID de corrélation
            $table->string('ip_address', 45)->nullable();
            $table->text('user_agent')->nullable();
            $table->string('url', 500)->nullable();
            $table->string('method', 10)->nullable(); // GET, POST, PUT, DELETE

            // Intégrité
            $table->string('checksum', 64)->nullable(); // SHA-256 pour intégrité

            // Horodatage (avec timezone)
            $table->timestampTz('performed_at')->useCurrent();

            $table->timestamps();

            // Index pour les recherches fréquentes
            $table->index('user_id');
            $table->index('action');
            $table->index('action_category');
            $table->index(['auditable_type', 'auditable_id']);
            $table->index('performed_at');
            $table->index('request_id');
            $table->index('institution_id');
        });

        // Index BRIN pour les requêtes temporelles
        DB::statement('CREATE INDEX audit_logs_performed_at_brin_idx ON audit_logs USING BRIN (performed_at)');

        // ====================================================================
        // PROTECTION CONTRE LA MODIFICATION (trigger)
        // ====================================================================
        DB::statement("
            CREATE OR REPLACE FUNCTION prevent_audit_log_modification()
            RETURNS TRIGGER AS $$
            BEGIN
                RAISE EXCEPTION 'Les enregistrements du journal d''audit ne peuvent pas être modifiés ou supprimés';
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

    public function down(): void
    {
        DB::statement('DROP TRIGGER IF EXISTS protect_audit_logs_delete ON audit_logs');
        DB::statement('DROP TRIGGER IF EXISTS protect_audit_logs_update ON audit_logs');
        DB::statement('DROP FUNCTION IF EXISTS prevent_audit_log_modification()');
        Schema::dropIfExists('audit_logs');
    }
};
