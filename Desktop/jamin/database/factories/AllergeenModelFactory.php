<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\AllergeenModel;

class AllergeenModelFactory extends Factory
{
    protected $model = AllergeenModel::class;

    public function definition()
    {
        return [
            'Naam' => $this->faker->word(),
            'Omschrijving' => $this->faker->sentence(6),
            'IsActief' => true,
        ];
    }
}
