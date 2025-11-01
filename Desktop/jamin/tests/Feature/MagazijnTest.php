<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;
use App\Models\Product;
use App\Models\ProductPerLeverancier;
use App\Models\ProductPerAllergeen;
use App\Models\Leverancier;

class MagazijnTest extends TestCase
{
    use RefreshDatabase;

    /** @test */
    public function magazijn_index_shows_products()
    {
        Product::factory()->create(["Naam" => "Test Product 1", "Barcode" => "12345"]);

        $response = $this->get(route('magazijn.index'));

        $response->assertStatus(200);
        $response->assertSeeText('Test Product 1');
    }

    /** @test */
    public function levering_info_shows_supplier_and_deliveries()
    {
        $product = Product::factory()->create(["Naam" => "Product A", "Barcode" => "11111"]);
        $leverancier = Leverancier::factory()->create(["Naam" => "Acme BV", "ContactPersoon" => "Jan Jansen", "Mobiel" => '06-12345678']);

        ProductPerLeverancier::factory()->create([
            'ProductId' => $product->Id,
            'LeverancierId' => $leverancier->Id,
            'DatumLevering' => now(),
            'Aantal' => 100,
            'DatumEerstVolgendeLevering' => now()->addDays(7)
        ]);

        $response = $this->get(route('magazijn.levering-info', $product->Id));

        $response->assertStatus(200);
        $response->assertSeeText('Acme BV');
        $response->assertSeeText('Jan Jansen');
    }

    /** @test */
    public function allergeen_info_shows_allergens_or_empty_state()
    {
        $product = Product::factory()->create(["Naam" => "Product B", "Barcode" => "22222"]);

        // ensure no allergens initially
        $response = $this->get(route('magazijn.allergeen-info', $product->Id));
        $response->assertStatus(200);
        $response->assertSeeText('geen bekende allergenen', false);
    }
}
