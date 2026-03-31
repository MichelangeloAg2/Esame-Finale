<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateIndirizziTable extends Migration
{
    public function up(): void
    {
        Schema::create('indirizzi', function (Blueprint $table) {

            $table->id();

            // collegamento utente
            $table->unsignedBigInteger('idUtente');

            // tipo indirizzo
            $table->unsignedBigInteger('idTipologiaIndirizzo');

            $table->string('via', 255);
            $table->string('citta', 100);
            $table->string('cap', 10);
            $table->string('provincia', 100);
            $table->string('stato', 100);

            $table->timestamps();
            $table->softDeletes();

            // chiavi esterne
            $table->foreign('idUtente')
                ->references('idUtente')
                ->on('utente')
                ->onDelete('cascade');

            $table->foreign('idTipologiaIndirizzo')
                ->references('idTipologiaIndirizzo')
                ->on('tipologiaIndirizzi')
                ->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('indirizzi');
    }
}
