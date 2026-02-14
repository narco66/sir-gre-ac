<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Table des mesures (séries temporelles)
 * Table volumineuse - optimisée avec partitionnement temporel et index
 */
return new class extends Migration
{
    public function up(): void
    {
        $isPgsql = DB::getDriverName() === 'pgsql';

        // ====================================================================
        // MESURES (Table principale des séries temporelles)
        // ====================================================================
        Schema::create('measurements', function (Blueprint $table) {
            $table->id();
            $table->foreignId('dataset_id')->constrained()->cascadeOnDelete();
            $table->foreignId('station_id')->constrained()->cascadeOnDelete();
            $table->foreignId('parameter_id')->constrained()->cascadeOnDelete();
            $table->foreignId('unit_id')->constrained()->cascadeOnDelete();

            // Valeur et horodatage
            $table->timestampTz('measured_at'); // Timestamp avec timezone
            $table->decimal('value', 20, 6);
            $table->decimal('original_value', 20, 6)->nullable(); // Si correction

            // Qualité et validation
            $table->string('validation_status', 20)->default('proposed'); // proposed, validated, rejected, suspect
            $table->string('quality_flag', 10)->nullable(); // Code qualité (ex: G=good, S=suspect, B=bad)
            $table->text('quality_comment')->nullable();

            // Méthode et source
            $table->string('measurement_method', 50)->nullable();
            $table->foreignId('import_batch_id')->nullable()->constrained()->nullOnDelete();

            // Métadonnées
            $table->json('metadata')->nullable();

            $table->timestamps();

            // Index composites pour les requêtes fréquentes
            $table->index(['station_id', 'parameter_id', 'measured_at'], 'measurements_station_param_time_idx');
            $table->index(['dataset_id', 'measured_at'], 'measurements_dataset_time_idx');
            $table->index(['station_id', 'measured_at'], 'measurements_station_time_idx');
            $table->index('validation_status');
            $table->index('import_batch_id');

            // Contrainte unique: une seule mesure par station/paramètre/timestamp
            $table->unique(['station_id', 'parameter_id', 'measured_at'], 'measurements_unique_observation');
        });

        // Créer un index BRIN pour les requêtes temporelles (plus efficace que B-tree pour les séries)
        if ($isPgsql) {
            DB::statement('CREATE INDEX measurements_measured_at_brin_idx ON measurements USING BRIN (measured_at)');
        }

        // ====================================================================
        // CORRECTIONS DE MESURES (Historique des modifications)
        // ====================================================================
        Schema::create('measurement_corrections', function (Blueprint $table) {
            $table->id();
            $table->foreignId('measurement_id')->constrained()->cascadeOnDelete();
            $table->decimal('old_value', 20, 6);
            $table->decimal('new_value', 20, 6);
            $table->string('old_validation_status', 20)->nullable();
            $table->string('new_validation_status', 20)->nullable();
            $table->text('reason');
            $table->foreignId('corrected_by')->constrained('users')->cascadeOnDelete();
            $table->timestamp('corrected_at');
            $table->timestamps();

            $table->index('measurement_id');
            $table->index('corrected_at');
        });

        // ====================================================================
        // AGRÉGATIONS PRÉ-CALCULÉES (pour les tableaux de bord)
        // ====================================================================
        Schema::create('measurement_aggregates', function (Blueprint $table) {
            $table->id();
            $table->foreignId('station_id')->constrained()->cascadeOnDelete();
            $table->foreignId('parameter_id')->constrained()->cascadeOnDelete();
            $table->string('period', 10); // hourly, daily, monthly, yearly
            $table->date('period_start');
            $table->date('period_end');

            // Statistiques
            $table->decimal('value_min', 20, 6)->nullable();
            $table->decimal('value_max', 20, 6)->nullable();
            $table->decimal('value_avg', 20, 6)->nullable();
            $table->decimal('value_sum', 20, 6)->nullable();
            $table->decimal('value_stddev', 20, 6)->nullable();
            $table->integer('count_total')->default(0);
            $table->integer('count_valid')->default(0);
            $table->integer('count_missing')->default(0);

            // Complétude
            $table->decimal('completeness_rate', 5, 2)->nullable(); // Pourcentage

            $table->timestamps();

            $table->unique(['station_id', 'parameter_id', 'period', 'period_start'], 'aggregates_unique');
            $table->index(['station_id', 'period', 'period_start']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('measurement_aggregates');
        Schema::dropIfExists('measurement_corrections');
        Schema::dropIfExists('measurements');
    }
};
