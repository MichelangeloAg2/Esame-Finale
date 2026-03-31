<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class UtenteRuoloUtenteAbilitaTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('utenteRuoli_utentiAbilita', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('idUtenteRuolo');
            $table->unsignedBigInteger('idUtenteAbilita');

            $table->timestamps();
            $table->softDeletes();

            $table->foreign('idUtenteRuolo')
                ->references('idUtenteRuolo')
                ->on('utenteRuoli')
                ->onDelete('cascade');

            $table->foreign('idUtenteAbilita')
                ->references('idUtenteAbilita')
                ->on('utenteAbilita')
                ->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('utenteRuolo_contattiAbilita');
    }
}
