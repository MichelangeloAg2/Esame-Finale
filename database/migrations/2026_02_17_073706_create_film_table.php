<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('film', function (Blueprint $table) {
            $table->id();
            $table->string('titolo');
            $table->text('descrizione')->nullable();
            $table->year('anno_uscita')->nullable();
            $table->integer('durata')->nullable(); // in minuti
            $table->string('regista')->nullable();
            $table->string('interpreti')->nullable();
            $table->foreignId('categoria_id')->constrained('categoria')->onDelete('cascade');
            $table->string('genere')->nullable();
            $table->string('locandina')->nullable();
            $table->string('video')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('film');
    }
};
