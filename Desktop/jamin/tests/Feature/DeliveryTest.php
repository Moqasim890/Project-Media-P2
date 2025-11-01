<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;
use App\Models\Product;
use App\Models\Leverancier;

class DeliveryTest extends TestCase
{
    use RefreshDatabase;

    /** @test */
    public function can_create_delivery_for_product()
    {
        $product = Product::factory()->create();
        $leverancier = Leverancier::factory()->create();

        $response = $this->post(route('deliveries.store', $product->Id), [
            'LeverancierId' => $leverancier->Id,
            'DatumLevering' => now()->toDateString(),
            'Aantal' => 10
        ]);

        $response->assertRedirect(route('magazijn.levering-info', $product->Id));
        $this->assertDatabaseHas('product_per_leverancier', [
            'ProductId' => $product->Id,
            'LeverancierId' => $leverancier->Id,
            'Aantal' => 10
        ]);
    }
}
