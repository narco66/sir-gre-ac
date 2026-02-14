<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('gis_style_versions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('gis_style_id')->constrained('gis_styles')->cascadeOnDelete();
            $table->unsignedInteger('version');
            $table->string('hash', 64);
            $table->longText('sld_content');
            $table->json('metadata')->nullable();
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();

            $table->unique(['gis_style_id', 'version']);
            $table->index('hash');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('gis_style_versions');
    }
};
