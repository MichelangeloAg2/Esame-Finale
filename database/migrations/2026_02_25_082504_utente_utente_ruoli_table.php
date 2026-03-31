<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use League\CommonMark\Extension\CommonMark\Parser\Block\BlockQuoteStartParser;

class UtenteUtenteRuoliTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('utente_utenteRuoli', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('idUtente');
            $table->unsignedBigInteger('idUtenteRuolo');

            $table->timestamps();
            $table->softDeletes();

            $table->foreign('idUtente')
                ->references('idUtente')
                ->on('utente')
                ->onDelete('cascade');

            $table->foreign('idUtenteRuolo')
                ->references('idUtenteRuolo')
                ->on('utenteRuoli')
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
        Schema::dropIfExists('utente_utenteRuoli');
    }
}
