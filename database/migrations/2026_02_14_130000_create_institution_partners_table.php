<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('institution_partners', function (Blueprint $table) {
            $table->id();
            $table->foreignId('institution_id')->constrained('institutions')->cascadeOnDelete();
            $table->foreignId('partner_institution_id')->constrained('institutions')->cascadeOnDelete();
            $table->boolean('is_active')->default(true);
            $table->timestamps();

            $table->unique(['institution_id', 'partner_institution_id'], 'institution_partners_unique_pair');
            $table->index(['partner_institution_id', 'is_active']);
        });

        if (DB::getDriverName() === 'pgsql') {
            DB::statement('ALTER TABLE institution_partners ADD CONSTRAINT institution_partners_not_self CHECK (institution_id <> partner_institution_id)');
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('institution_partners');
    }
};
