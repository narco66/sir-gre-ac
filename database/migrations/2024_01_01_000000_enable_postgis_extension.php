<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

/**
 * Active les extensions PostgreSQL nécessaires pour SIR-GRE-AC
 */
return new class extends Migration
{
    public function up(): void
    {
        // PostGIS pour les données géospatiales
        DB::statement('CREATE EXTENSION IF NOT EXISTS postgis');

        // UUID pour les identifiants uniques
        DB::statement('CREATE EXTENSION IF NOT EXISTS "uuid-ossp"');

        // Recherche floue (pour la recherche dans les noms)
        DB::statement('CREATE EXTENSION IF NOT EXISTS fuzzystrmatch');
    }

    public function down(): void
    {
        // Note: On ne supprime pas les extensions car elles peuvent être utilisées par d'autres bases
        // DB::statement('DROP EXTENSION IF EXISTS postgis CASCADE');
    }
};
