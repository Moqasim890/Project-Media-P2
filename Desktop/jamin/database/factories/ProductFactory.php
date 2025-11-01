<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\Product;

class ProductFactory extends Factory
{
    protected $model = Product::class;

    public function definition()
    {
        return [
            'Naam' => $this->faker->word() . ' ' . $this->faker->randomNumber(3),
            'Barcode' => (string)$this->faker->unique()->numberBetween(100000, 999999),
            'IsActief' => true,
            'Opmerking' => null
        ];
    }
}
