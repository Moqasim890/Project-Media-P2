<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ProductController extends Controller
{
    public function index()
    {
        $products = DB::select('CALL sp_GetAllProducts()');
        return view('products.index', ['products' => $products, 'title' => 'Producten']);
    }

    public function create()
    {
        return view('products.create', ['title' => 'Nieuw product']);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'Naam' => 'required|string|max:255',
            'Barcode' => 'required|string|max:13|unique:Product,Barcode',
            'Opmerking' => 'nullable|string|max:250'
        ]);

        $res = DB::select('CALL sp_CreateProduct(?, ?, ?)', [$data['Naam'], $data['Barcode'], $data['Opmerking'] ?? null]);
        $id = $res[0]->Id ?? null;

        return redirect()->route('products.index')->with('status', 'Product aangemaakt.');
    }

    public function edit($id)
    {
        $rows = DB::select('CALL sp_GetProductById(?)', [$id]);
        if (empty($rows)) {
            abort(404);
        }
        $product = $rows[0];
        return view('products.edit', ['product' => $product, 'title' => 'Product bewerken']);
    }

    public function update(Request $request, $id)
    {
        $data = $request->validate([
            'Naam' => 'required|string|max:255',
            'Barcode' => 'required|string|max:13',
            'Opmerking' => 'nullable|string|max:250',
            'IsActief' => 'nullable'
        ]);

        $isActief = isset($data['IsActief']) ? 1 : 0;

        DB::select('CALL sp_UpdateProduct(?, ?, ?, ?, ?)', [$id, $data['Naam'], $data['Barcode'], $data['Opmerking'] ?? null, $isActief]);

        return redirect()->route('products.index')->with('status', 'Product bijgewerkt.');
    }

    public function destroy($id)
    {
        DB::select('CALL sp_DeleteProduct(?)', [$id]);
        return redirect()->route('products.index')->with('status', 'Product verwijderd.');
    }
}
