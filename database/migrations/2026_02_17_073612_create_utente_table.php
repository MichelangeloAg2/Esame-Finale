<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateUtenteTable extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('utente', function (Blueprint $table) {
            $table->bigIncrements('idUtente');
            $table->string('nome', 40)->nullable();
            $table->string('cognome', 40)->nullable();
            $table->unsignedTinyInteger('sesso')->nullable();
            $table->string('email', 100)->unique();
            $table->string('password', 255)->nullable();
            $table->string('codice_fiscale')->unique();
            $table->enum('ruolo', ['admin', 'user', 'guest'])->default('guest');
            $table->string('telefono')->nullable();
            $table->string('indirizzo')->nullable();
            $table->string('citta')->nullable();
            $table->string('cap')->nullable();
            $table->string('paese')->nullable();
            $table->decimal('crediti', 10, 2)->default(0);
            $table->boolean('abbonamento_attivo')->default(false);
            $table->rememberToken();
            $table->softDeletes();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('utente');
    }
}
