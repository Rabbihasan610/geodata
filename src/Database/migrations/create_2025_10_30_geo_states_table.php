<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('geo_states', function (Blueprint $table) {
            $table->id();
            $table->foreignId('geo_country_id')->constrained()->cascadeOnDelete();
            $table->string('name');
            $table->string('state_code', 10)->nullable();
            $table->string('iso2', 40)->nullable();
            $table->string('iso3166_2', 40)->nullable();
            $table->string('type', 40)->nullable();
            $table->string('latitude', 80)->nullable();
            $table->string('longitude', 80)->nullable();
            $table->string('timezone', 80)->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('geo_states');
    }
};
