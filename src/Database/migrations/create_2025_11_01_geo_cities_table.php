<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('geo_cities', function (Blueprint $table) {
            $table->id();
            $table->foreignId('geo_country_id')->constrained()->cascadeOnDelete();
            $table->foreignId('geo_state_id')->constrained()->cascadeOnDelete();
            $table->string('name');
            $table->string('latitude', 80)->nullable();
            $table->string('longitude', 80)->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('geo_cities');
    }
};
