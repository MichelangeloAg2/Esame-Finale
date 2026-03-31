<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('storico_password', function (Blueprint $table) {
            $table->id('idPassword');
            $table->unsignedBigInteger('idUtente');
            $table->string('password_hash');
            $table->timestamps();

            $table->foreign('idUtente')->references('idUtente')->on('utente')->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('storico_password');
    }
};
