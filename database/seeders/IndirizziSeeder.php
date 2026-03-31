<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Indirizzi;
use App\Models\Utente;

class IndirizziSeeder extends Seeder
{
    public function run()
    {

        $utenti = Utente::all();

        foreach ($utenti as $utente) {

            Indirizzi::create([
                'idUtente' => $utente->idUtente,
                'idTipologiaIndirizzo' => 1,
                'via' => 'Via Roma 10',
                'citta' => 'Milano',
                'cap' => '20100',
                'provincia' => 'MI',
                'stato' => 'Italia'
            ]);
        }
    }
}
