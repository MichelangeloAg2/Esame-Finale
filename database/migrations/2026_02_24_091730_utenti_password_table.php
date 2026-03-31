<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class UtentiPasswordTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('utenti_password', function (Blueprint $table) {
            $table->id("idUtentePassword");
            $table->unsignedBigInteger("idUtente");
            $table->string("psw");
            $table->string("sale");
            $table->timestamps();

            $table->index("idUtente");
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('utenti_password');
    }
}
