<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('nazione', function (Blueprint $table) {
            $table->id('idNazione');
            $table->string('nome', 100);
            $table->string('continente', 45);
            $table->string('iso', 2);
            $table->string('iso3', 3);
            $table->string('prefissoTelefonisco', 45)->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('nazione');
    }
};
