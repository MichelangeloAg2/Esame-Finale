<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class UtentiSessioniTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('contattiSessioni', function (Blueprint $table) {
            $table->id('idUtenteSessione');
            $table->unsignedBigInteger('idUtente');
            $table->text('token');
            $table->integer('inizioSessione');
            $table->timestamps();
            $table->softDeletes();

            $table->index('idUtente');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('contattiSessioni');
    }
}
