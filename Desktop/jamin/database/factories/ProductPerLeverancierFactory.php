<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\ProductPerLeverancier;
use App\Models\Product;
use App\Models\Leverancier;

class ProductPerLeverancierFactory extends Factory
{
    protected $model = ProductPerLeverancier::class;

    public function definition()
    {
        return [
            'ProductId' => Product::factory(),
            'LeverancierId' => Leverancier::factory(),
            'DatumLevering' => $this->faker->dateTimeBetween('-30 days', 'now'),
            'Aantal' => $this->faker->numberBetween(1, 500),
            'DatumEerstVolgendeLevering' => $this->faker->dateTimeBetween('now', '+30 days'),
            'IsActief' => true,
            'Opmerking' => null
        ];
    }
}
