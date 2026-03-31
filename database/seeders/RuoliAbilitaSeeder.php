<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\ContattoRuolo;
use App\Models\ContattoAbilita;

class RuoliAbilitaSeeder extends Seeder
{
    public function run()
    {
        $admin = ContattoRuolo::where('nome', 'Amministratore')->first();
        $utente = ContattoRuolo::where('nome', 'Utente')->first();
        $ospite = ContattoRuolo::where('nome', 'Ospite')->first();

        $abilita = ContattoAbilita::all()->keyBy('nome');

        // ADMIN → tutte
        $admin->abilita()->sync($abilita->pluck('idUtenteAbilita'));

        // UTENTE → leggere + aggiornare
        $utente->abilita()->sync([
            $abilita['leggere']->idUtenteAbilita,
            $abilita['aggiornare']->idUtenteAbilita,
        ]);

        // OSPITE → nessuna abilità
        $ospite->abilita()->sync([]);
    }
}
