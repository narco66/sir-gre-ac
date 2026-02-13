<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Tables pour le workflow de validation et publication
 */
return new class extends Migration
{
    public function up(): void
    {
        // ====================================================================
        // WORKFLOWS DE VALIDATION
        // ====================================================================
        Schema::create('validation_workflows', function (Blueprint $table) {
            $table->id();
            $table->foreignId('dataset_id')->constrained()->cascadeOnDelete();
            $table->foreignId('import_batch_id')->nullable()->constrained()->nullOnDelete();

            // État courant
            $table->string('state', 20)->default('proposed'); // proposed, in_review, validated, published, rejected, retired

            // Métadonnées
            $table->text('notes')->nullable();
            $table->json('metadata')->nullable();

            // Dates clés
            $table->timestamp('submitted_at')->nullable();
            $table->timestamp('reviewed_at')->nullable();
            $table->timestamp('validated_at')->nullable();
            $table->timestamp('published_at')->nullable();
            $table->timestamp('rejected_at')->nullable();
            $table->timestamp('retired_at')->nullable();

            // Acteurs
            $table->foreignId('submitted_by')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('reviewed_by')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('validated_by')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('published_by')->nullable()->constrained('users')->nullOnDelete();

            $table->timestamps();

            $table->index('dataset_id');
            $table->index('state');
            $table->index('submitted_at');
        });

        // ====================================================================
        // ACTIONS DU WORKFLOW (Journal des transitions)
        // ====================================================================
        Schema::create('workflow_actions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('workflow_id')->constrained('validation_workflows')->cascadeOnDelete();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();

            $table->string('action', 30); // submit, review, validate, reject, publish, retire, restore
            $table->string('from_state', 20);
            $table->string('to_state', 20);

            $table->text('comment')->nullable();
            $table->json('metadata')->nullable();
            $table->string('ip_address', 45)->nullable();

            $table->timestamp('performed_at');
            $table->timestamps();

            $table->index('workflow_id');
            $table->index('user_id');
            $table->index('action');
            $table->index('performed_at');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('workflow_actions');
        Schema::dropIfExists('validation_workflows');
    }
};
