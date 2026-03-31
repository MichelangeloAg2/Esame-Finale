<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class UtentiAuthTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('utenti_auth', function (Blueprint $table) {
            $table->id("idUtenteAuth");
            $table->unsignedBigInteger("idUtente");
            $table->string("user")->unique();
            $table->string("sfida")->nullable();
            $table->string("secretJWT")->nullable();
            $table->integer("inizioSfida")->nullable();
            $table->timestamps();

            $table->index("idUtente");
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('utenti_auth');
    }
}
