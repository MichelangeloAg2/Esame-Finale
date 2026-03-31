<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Utente;
use App\Models\ContattoRuolo;

class UtenteRuoliSeeder extends Seeder
{
    public function run()
    {
        $utenti = Utente::all();
        // ruolo di default
        $ruoloUtente = ContattoRuolo::where('nome', 'Utente')->first();

        foreach ($utenti as $utente) {

            // se NON ha ruoli → assegno "Utente"
            if ($utente->ruoli()->count() === 0) {
                $utente->ruoli()->attach($ruoloUtente->idUtenteRuolo);
            }
        }

        // assegno admin manuale
        $admin = Utente::find(1);

        if ($admin) {
            $ruoloAdmin = ContattoRuolo::where('nome', 'Amministratore')->first();

            $admin->ruoli()->sync([$ruoloAdmin->idUtenteRuolo]);
        }
    }
}
