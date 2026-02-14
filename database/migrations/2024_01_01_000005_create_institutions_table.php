<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Table des institutions (Commission, ministères, agences, organismes de bassins, partenaires)
 */
return new class extends Migration
{
    public function up(): void
    {
        $isPgsql = DB::getDriverName() === 'pgsql';

        Schema::create('institutions', function (Blueprint $table) use ($isPgsql) {
            $table->id();
            $uuid = $table->uuid('uuid')->unique();
            if ($isPgsql) {
                $uuid->default(DB::raw('uuid_generate_v4()'));
            } else {
                $uuid->nullable();
            }
            $table->string('code', 50)->unique();
            $table->string('name');
            $table->string('short_name', 50)->nullable();
            $table->string('type', 50); // commission, ministry, agency, basin_org, partner, research, ngo, other
            $table->string('country_code', 2)->nullable(); // ISO 3166-1 alpha-2
            $table->text('description')->nullable();
            $table->string('address')->nullable();
            $table->string('city')->nullable();
            $table->string('email')->nullable();
            $table->string('phone', 50)->nullable();
            $table->string('website')->nullable();
            $table->string('logo_path')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
            $table->softDeletes();

            // Index
            $table->index('type');
            $table->index('country_code');
            $table->index('is_active');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('institutions');
    }
};
