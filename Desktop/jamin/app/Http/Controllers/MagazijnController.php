<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\ProductPerLeverancier;
use App\Models\ProductPerAllergeen;
use App\Models\Leverancier;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class MagazijnController extends Controller
{
    /**
     * Display the warehouse overview (Overzicht Magazijn Jamin)
     * Shows all products sorted by barcode ascending
     */
    public function index()
    {
        $products = Product::orderBy('Barcode', 'asc')->get();
        
        return view('magazijn.index', [
            'title' => 'Overzicht Magazijn Jamin',
            'products' => $products
        ]);
    }

    /**
     * Show delivery information for a specific product (User Story 1)
     * 
     * @param int $productId
     */
    public function leveringInfo($productId)
    {
        $product = Product::findOrFail($productId);
        
        // Get all deliveries for this product with supplier info
        $leveringen = ProductPerLeverancier::with('leverancier')
            ->where('ProductId', $productId)
            ->orderBy('DatumLevering', 'asc')
            ->get();

        // Check if product has any deliveries (Scenario 2)
        if ($leveringen->isEmpty()) {
            return view('magazijn.levering-info', [
                'title' => 'Levering Informatie',
                'product' => $product,
                'leveringen' => $leveringen,
                'hasStock' => false,
                'expectedDelivery' => '30-04-2023' // As per scenario 2
            ]);
        }

        // Get supplier information from first delivery
        $leverancier = $leveringen->first()->leverancier;

        return view('magazijn.levering-info', [
            'title' => 'Levering Informatie',
            'product' => $product,
            'leveringen' => $leveringen,
            'leverancier' => $leverancier,
            'hasStock' => true
        ]);
    }

    /**
     * Show allergen information for a specific product (User Story 2)
     * 
     * @param int $productId
     */
    public function allergeenInfo($productId)
    {
        $product = Product::findOrFail($productId);
        
        // Get all allergens for this product
        $allergenen = DB::table('product_per_allergeen as ppa')
            ->join('allergeen as a', 'ppa.AllergeenId', '=', 'a.Id')
            ->where('ppa.ProductId', $productId)
            ->select('a.Id', 'a.Naam', 'a.Omschrijving')
            ->orderBy('a.Naam', 'asc')
            ->get();

        // Check if product has any allergens (Scenario 2)
        $hasAllergenen = $allergenen->isNotEmpty();

        return view('magazijn.allergeen-info', [
            'title' => 'Overzicht Allergenen',
            'product' => $product,
            'allergenen' => $allergenen,
            'hasAllergenen' => $hasAllergenen
        ]);
    }
}
