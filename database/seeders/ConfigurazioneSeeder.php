<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Configurazione;

class ConfigurazioneSeeder extends Seeder
{
    public function run(): void
    {
        $config = [
            ['chiave' => 'durataSfida', 'valore' => 300],
            ['chiave' => 'maxLoginErrati', 'valore' => 5],
            ['chiave' => 'durataSessione', 'valore' => 3600],
        ];

        foreach ($config as $c) {
            Configurazione::updateOrCreate(
                ['chiave' => $c['chiave']],
                ['valore' => $c['valore']]
            );
        }
    }
}
