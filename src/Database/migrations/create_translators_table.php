<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('geo_translators', function (Blueprint $table) {
            $table->id();
            $table->string('type')->index(); // e.g., 'global', 'country', 'state'
            $table->string('key')->index();
            $table->string('locale', 10)->index();
            $table->text('value');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('geo_translators');
    }
};
