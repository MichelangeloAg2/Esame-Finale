<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('utente', function (Blueprint $table) {

            // aggiungiamo le colonne mancanti
            if (!Schema::hasColumn('utente', 'password_sha')) {
                $table->string('password_sha', 255)->nullable()->after('password');
            }

            if (!Schema::hasColumn('utente', 'salt')) {
                $table->string('salt', 255)->nullable()->after('password_sha');
            }

            if (!Schema::hasColumn('utente', 'secret_jwt')) {
                $table->string('secret_jwt', 255)->nullable()->after('salt');
            }

            if (!Schema::hasColumn('utente', 'jwt_token')) {
                $table->text('jwt_token')->nullable()->after('secret_jwt');
            }

            if (!Schema::hasColumn('utente', 'tentativi_login')) {
                $table->integer('tentativi_login')->default(0)->after('jwt_token');
            }

            if (!Schema::hasColumn('utente', 'locked_until')) {
                $table->timestamp('locked_until')->nullable()->after('tentativi_login');
            }
        });
    }

    public function down(): void
    {
        Schema::table('utente', function (Blueprint $table) {
            $table->dropColumn([
                'password_sha',
                'salt',
                'secret_jwt',
                'jwt_token',
                'tentativi_login',
                'locked_until'
            ]);
        });
    }
};
