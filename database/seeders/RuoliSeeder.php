<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\ContattoRuolo;

class RuoliSeeder extends Seeder
{
    public function run()
    {
        ContattoRuolo::insert([
            ['nome' => 'Amministratore'],
            ['nome' => 'Utente'],
            ['nome' => 'Ospite'],
        ]);
    }
}
