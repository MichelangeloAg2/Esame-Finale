<?php

namespace Database\Factories;

use App\Models\Categoria;
use Illuminate\Database\Eloquent\Factories\Factory;

class CategoriaFactory extends Factory
{
    protected $model = Categoria::class;

    public function definition()
    {
        return [
            'nome' => ucfirst($this->faker->unique()->word()),
            'descrizione' => $this->faker->sentence(8),
        ];
    }
}
