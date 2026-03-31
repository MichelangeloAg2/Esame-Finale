<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            CategoriaSeeder::class,
            UtenteSeeder::class,
            FilmSeeder::class,
            SerieSeeder::class,
            EpisodioSeeder::class,
            TipologiaIndirizziSeeder::class,
            NazioniSeeder::class,
            ComuneSeeder::class,
            RuoliSeeder::class,
            AbilitaSeeder::class,
            RuoliAbilitaSeeder::class,
            ConfigurazioneSeeder::class,
            IndirizziSeeder::class,
            UtenteRuoliSeeder::class
        ]);
    }
}
