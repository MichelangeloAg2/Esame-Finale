<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\ContattoAbilita;

class AbilitaSeeder extends Seeder
{
    public function run()
    {
        ContattoAbilita::insert([
            ['nome' => 'leggere'],
            ['nome' => 'creare'],
            ['nome' => 'aggiornare'],
            ['nome' => 'eliminare'],
        ]);
    }
}
