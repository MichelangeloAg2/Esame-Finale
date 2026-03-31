<?php

namespace Database\Factories;

use App\Models\Preferiti;
use App\Models\Utente;
use App\Models\Film;
use Illuminate\Database\Eloquent\Factories\Factory;

class PreferitiFactory extends Factory
{
    protected $model = Preferiti::class;

    public function definition()
    {
        return [
            'idUtente' => Utente::inRandomOrder()->first()?->idUtente ?? Utente::factory(),
            'film_id' => Film::inRandomOrder()->first()?->id ?? Film::factory(),
            'serie_id' => null,
        ];
    }
}
