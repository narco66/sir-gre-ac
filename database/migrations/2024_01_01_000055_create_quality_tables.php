<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Tables pour le contrôle qualité des données
 */
return new class extends Migration
{
    public function up(): void
    {
        // ====================================================================
        // RÈGLES DE QUALITÉ
        // ====================================================================
        Schema::create('quality_rules', function (Blueprint $table) {
            $table->id();
            $table->string('code', 50)->unique();
            $table->string('name');
            $table->text('description')->nullable();
            $table->string('category', 30); // validity, completeness, consistency, uniqueness, timeliness, spatial
            $table->string('severity', 20)->default('warning'); // info, warning, critical
            $table->string('target_entity', 50)->nullable(); // station, measurement, dataset, infrastructure
            $table->json('rule_expression'); // Expression de la règle (JSON)
            $table->text('error_message')->nullable(); // Message d'erreur personnalisé
            $table->integer('execution_order')->default(100);
            $table->boolean('is_active')->default(true);
            $table->timestamps();

            $table->index('category');
            $table->index('severity');
            $table->index('target_entity');
            $table->index('is_active');
        });

        // ====================================================================
        // RÉSULTATS DE QUALITÉ
        // ====================================================================
        Schema::create('quality_results', function (Blueprint $table) {
            $table->id();
            $table->foreignId('import_batch_id')->nullable()->constrained()->cascadeOnDelete();
            $table->foreignId('dataset_id')->constrained()->cascadeOnDelete();
            $table->foreignId('quality_rule_id')->constrained()->cascadeOnDelete();

            // Référence à l'entité contrôlée (polymorphique)
            $table->nullableMorphs('target');

            // Résultats
            $table->boolean('passed')->default(false);
            $table->decimal('score', 5, 2)->nullable(); // 0 à 100
            $table->json('details')->nullable(); // Détails de l'erreur/avertissement
            $table->bigInteger('affected_records')->default(0);

            // Contexte
            $table->foreignId('executed_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('executed_at');

            $table->timestamps();

            $table->index('dataset_id');
            $table->index('import_batch_id');
            $table->index('quality_rule_id');
            $table->index('passed');
            $table->index('executed_at');
        });

        // ====================================================================
        // SCORES QUALITÉ AGRÉGÉS PAR DATASET
        // ====================================================================
        Schema::create('dataset_quality_scores', function (Blueprint $table) {
            $table->id();
            $table->foreignId('dataset_id')->constrained()->cascadeOnDelete();
            $table->date('assessed_date');

            // Scores par catégorie
            $table->decimal('validity_score', 5, 2)->nullable();
            $table->decimal('completeness_score', 5, 2)->nullable();
            $table->decimal('consistency_score', 5, 2)->nullable();
            $table->decimal('uniqueness_score', 5, 2)->nullable();
            $table->decimal('timeliness_score', 5, 2)->nullable();
            $table->decimal('spatial_score', 5, 2)->nullable();

            // Score global
            $table->decimal('overall_score', 5, 2)->nullable();

            // Statistiques
            $table->integer('rules_passed')->default(0);
            $table->integer('rules_failed')->default(0);
            $table->integer('critical_issues')->default(0);
            $table->integer('warnings')->default(0);

            $table->json('summary')->nullable();
            $table->timestamps();

            $table->unique(['dataset_id', 'assessed_date']);
            $table->index('assessed_date');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('dataset_quality_scores');
        Schema::dropIfExists('quality_results');
        Schema::dropIfExists('quality_rules');
    }
};
