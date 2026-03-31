<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Categoria;

class CategoriaSeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            'Azione',
            'Drammatico',
            'Commedia',
            'Fantascienza',
            'Documentario',
            'Horror',
            'Animazione',
            'Fantasy'
        ];

        foreach ($categories as $c) {
            Categoria::create(['nome' => $c]);
        }
    }
}
