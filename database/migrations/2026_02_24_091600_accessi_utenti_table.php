<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AccessiUtentiTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('utentiAccessi', function (Blueprint $table) {
            $table->id("id");
            $table->unsignedBigInteger("idUtente");
            $table->tinyInteger("autenticato");
            $table->string("ip");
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
        Schema::dropIfExists('utentiAccessi');
    }
}
