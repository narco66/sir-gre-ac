<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Tables des datasets et métadonnées
 */
return new class extends Migration
{
    public function up(): void
    {
        // ====================================================================
        // DATASETS (Jeux de données)
        // ====================================================================
        Schema::create('datasets', function (Blueprint $table) {
            $table->id();
            $table->uuid('uuid')->unique()->default(DB::raw('uuid_generate_v4()'));
            $table->string('code', 50)->unique();
            $table->string('title');
            $table->text('description')->nullable();

            // Institution propriétaire
            $table->foreignId('institution_id')->constrained();

            // Classification et accès
            $table->string('classification', 20)->default('shared'); // public, shared, sensitive, restricted
            $table->string('license', 100)->nullable(); // CC-BY, CC-BY-SA, proprietary, etc.
            $table->text('access_constraints')->nullable();

            // Couverture
            $table->json('spatial_coverage')->nullable(); // Liste des pays/bassins couverts
            $table->date('temporal_coverage_start')->nullable();
            $table->date('temporal_coverage_end')->nullable();

            // Mise à jour
            $table->string('update_frequency', 30)->nullable(); // daily, weekly, monthly, quarterly, yearly, ad_hoc
            $table->timestamp('last_updated_at')->nullable();

            // Workflow
            $table->string('status', 20)->default('draft'); // draft, proposed, in_review, validated, published, rejected, retired

            // Qualité
            $table->decimal('quality_score', 5, 2)->nullable(); // Score de 0 à 100
            $table->timestamp('quality_assessed_at')->nullable();

            // Statistiques
            $table->bigInteger('record_count')->default(0);
            $table->bigInteger('download_count')->default(0);
            $table->bigInteger('view_count')->default(0);

            $table->timestamps();
            $table->softDeletes();

            // Index
            $table->index('classification');
            $table->index('status');
            $table->index('institution_id');
            $table->index('update_frequency');
            $table->fullText('title');
            $table->fullText(['title', 'description']);
        });

        // ====================================================================
        // VERSIONS DE MÉTADONNÉES (historisation)
        // ====================================================================
        Schema::create('dataset_metadata_versions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('dataset_id')->constrained()->cascadeOnDelete();
            $table->integer('version')->default(1);

            // Métadonnées ISO 19115 simplifiées
            $table->string('producer')->nullable(); // Producteur/responsable
            $table->text('collection_method')->nullable(); // Méthode de collecte
            $table->text('quality_description')->nullable();
            $table->string('language', 10)->default('fr');
            $table->string('character_set', 20)->default('UTF-8');
            $table->string('topic_category')->nullable(); // ISO 19115 topic categories
            $table->json('keywords')->nullable();
            $table->text('use_constraints')->nullable();
            $table->string('contact_name')->nullable();
            $table->string('contact_email')->nullable();
            $table->string('contact_phone', 50)->nullable();

            // Intégrité
            $table->string('checksum', 64)->nullable(); // SHA-256 du contenu
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();

            $table->timestamp('published_at')->nullable();
            $table->timestamps();

            // Contrainte unique: une seule version par numéro par dataset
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
