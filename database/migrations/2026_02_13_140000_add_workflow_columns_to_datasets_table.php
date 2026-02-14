<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('datasets', function (Blueprint $table) {
            if (!Schema::hasColumn('datasets', 'version')) {
                $table->unsignedInteger('version')->default(1)->after('status');
            }

            if (!Schema::hasColumn('datasets', 'published_at')) {
                $table->timestamp('published_at')->nullable()->after('version');
            }

            if (!Schema::hasColumn('datasets', 'retired_at')) {
                $table->timestamp('retired_at')->nullable()->after('published_at');
            }
        });
    }

    public function down(): void
    {
        Schema::table('datasets', function (Blueprint $table) {
            if (Schema::hasColumn('datasets', 'retired_at')) {
                $table->dropColumn('retired_at');
            }

            if (Schema::hasColumn('datasets', 'published_at')) {
                $table->dropColumn('published_at');
            }

            if (Schema::hasColumn('datasets', 'version')) {
                $table->dropColumn('version');
            }
        });
    }
};
