<?php

namespace Database\Factories;

use App\Models\Film;
use App\Models\Categoria;
use Illuminate\Database\Eloquent\Factories\Factory;

class FilmFactory extends Factory
{
    protected $model = Film::class;

    public function definition()
    {
        $category = Categoria::inRandomOrder()->first();
        if (!$category) {
            $category = Categoria::factory()->create();
        }

        return [
            'titolo' => ucfirst($this->faker->sentence(3)),
            'descrizione' => $this->faker->paragraph(),
            'anno_uscita' => $this->faker->year(),
            'durata' => $this->faker->numberBetween(80, 180),
            'regista' => $this->faker->name(),
            'categoria_id' => $category->id,
        ];
    }
}
