<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('autenticazioni_utenti', function (Blueprint $table) {
            $table->id('idAutenticazione');
            $table->unsignedBigInteger('idUtente');

            $table->string('sale')->nullable();
            $table->string('secret_jwt')->nullable();
            $table->string('password_cifrata')->nullable();
            $table->integer('tentativi_login')->default(0);
            $table->text('jwt_token')->nullable();
            $table->timestamp('jwt_creato_il')->nullable();

            $table->timestamps();

            $table->foreign('idUtente')
                ->references('idUtente')->on('utente')
                ->onDelete('cascade');
        });
    }

    public function down()
    {
        Schema::dropIfExists('autenticazioni_utenti');
    }
};
