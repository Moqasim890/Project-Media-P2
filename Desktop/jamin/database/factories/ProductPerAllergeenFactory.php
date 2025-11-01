<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\ProductPerAllergeen;
use App\Models\Product;
use App\Models\AllergeenModel;

class ProductPerAllergeenFactory extends Factory
{
    protected $model = ProductPerAllergeen::class;

    public function definition()
    {
        return [
            'ProductId' => Product::factory(),
            'AllergeenId' => AllergeenModel::factory(),
            'IsActief' => true,
            'Opmerking' => null,
        ];
    }
}
