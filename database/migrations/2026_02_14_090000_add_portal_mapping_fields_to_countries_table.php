<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('countries', function (Blueprint $table) {
            if (!Schema::hasColumn('countries', 'slug')) {
                $table->string('slug')->nullable()->unique();
            }

            if (!Schema::hasColumn('countries', 'summary')) {
                $table->text('summary')->nullable();
            }

            if (!Schema::hasColumn('countries', 'bbox')) {
                $table->json('bbox')->nullable();
            }

            if (!Schema::hasColumn('countries', 'geoserver_workspace')) {
                $table->string('geoserver_workspace')->nullable();
            }

            if (!Schema::hasColumn('countries', 'geoserver_layer_prefix')) {
                $table->string('geoserver_layer_prefix')->nullable();
            }
        });
    }

    public function down(): void
    {
        Schema::table('countries', function (Blueprint $table) {
            if (Schema::hasColumn('countries', 'geoserver_layer_prefix')) {
                $table->dropColumn('geoserver_layer_prefix');
            }
            if (Schema::hasColumn('countries', 'geoserver_workspace')) {
                $table->dropColumn('geoserver_workspace');
            }
            if (Schema::hasColumn('countries', 'bbox')) {
                $table->dropColumn('bbox');
            }
            if (Schema::hasColumn('countries', 'summary')) {
                $table->dropColumn('summary');
            }
            if (Schema::hasColumn('countries', 'slug')) {
                $table->dropUnique(['slug']);
                $table->dropColumn('slug');
            }
        });
    }
};
