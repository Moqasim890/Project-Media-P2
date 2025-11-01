<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\Leverancier;

class LeverancierFactory extends Factory
{
    protected $model = Leverancier::class;

    public function definition()
    {
        return [
            'Naam' => $this->faker->company(),
            'ContactPersoon' => $this->faker->name(),
            'LeverancierNummer' => 'L' . $this->faker->unique()->numerify('##########'),
            'Mobiel' => '06-' . $this->faker->numerify('########'),
            'IsActief' => true,
            'Opmerking' => null
        ];
    }
}
