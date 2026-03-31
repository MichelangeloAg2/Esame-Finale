<?php

namespace App\Providers;

use App\Models\ContattoRuolo;
use App\Models\ContattoAbilita;
use Illuminate\Foundation\Support\Providers\AuthServiceProvider as ServiceProvider;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Schema;
use App\Models\Utente;


class AuthServiceProvider extends ServiceProvider
{
    public function boot(): void
    {
        $this->registerPolicies();

        if (app()->environment() !== 'testing') {

            // controllo esistenza tabelle
            if (Schema::hasTable('contatto_ruoli')) {

                ContattoRuolo::all()->each(function (ContattoRuolo $ruolo) {

                    Gate::define($ruolo->nome, function (Utente $utente) use ($ruolo) {
                        return $utente->ruoli()
                            ->where('nome', $ruolo->nome)
                            ->exists();
                    });
                });
            }

            if (Schema::hasTable('contatto_abilita')) {

                ContattoAbilita::all()->each(function (ContattoAbilita $abilita) {

                    Gate::define($abilita->nome, function (Utente $utente) use ($abilita) {

                        return $utente->ruoli()
                            ->whereHas('abilita', function ($query) use ($abilita) {
                                $query->where('nome', $abilita->nome);
                            })
                            ->exists();
                    });
                });
            }
        }
    }
}
