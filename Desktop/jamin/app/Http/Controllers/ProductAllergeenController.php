<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\Product;

class ProductAllergeenController extends Controller
{
    public function edit($productId)
    {
        $product = Product::findOrFail($productId);
        $allergenen = DB::select('SELECT * FROM Allergeen ORDER BY Naam');
        $linked = DB::select('CALL sp_GetAllergenenByProduct(?)', [$productId]);
        $linkedIds = array_map(function($r){ return $r->Id; }, $linked);
        return view('products.allergenen', compact('product', 'allergenen', 'linkedIds'));
    }

    public function update(Request $request, $productId)
    {
        $data = $request->validate([
            'allergenen' => 'array',
            'allergenen.*' => 'integer'
        ]);

        $selected = $data['allergenen'] ?? [];

        // current linked
        $current = DB::select('CALL sp_GetAllergenenByProduct(?)', [$productId]);
        $currentIds = array_map(function($r){ return $r->Id; }, $current);

        // add new
        foreach (array_diff($selected, $currentIds) as $addId) {
            DB::select('CALL sp_AddAllergeenToProduct(?, ?)', [$productId, $addId]);
        }

        // remove unselected
        foreach (array_diff($currentIds, $selected) as $removeId) {
            DB::select('CALL sp_RemoveAllergeenFromProduct(?, ?)', [$productId, $removeId]);
        }

        return redirect()->route('magazijn.allergeen-info', $productId)->with('status', 'Allergenen bijgewerkt.');
    }
}
