<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateComuneTable extends Migration
{
    public function up()
    {
        Schema::create('comune', function (Blueprint $table) {
            $table->id('idComune');
            $table->string('nomeComune', 150);
            $table->string('regione', 100);
            $table->string('siglaProvincia', 2);
            $table->string('codice_catastale', 10)->nullable();
            $table->string('cap', 5)->nullable();
            $table->softDeletes();
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('comune');
    }
}
