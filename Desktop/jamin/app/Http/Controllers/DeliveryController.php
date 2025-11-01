<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\Product;
use App\Models\Leverancier;
use App\Models\ProductPerLeverancier;

class DeliveryController extends Controller
{
    public function create($productId)
    {
        $product = Product::findOrFail($productId);
        // prefer stored procedure on MySQL, fall back to Eloquent when using sqlite/testing
        $driver = DB::connection()->getDriverName();
        if ($driver === 'sqlite' || app()->environment('testing')) {
            $leveranciers = Leverancier::all();
        } else {
            $leveranciers = DB::select('CALL sp_GetAllLeveranciers()');
        }
        return view('deliveries.create', compact('product', 'leveranciers'));
    }

    public function store(Request $request, $productId)
    {
        $data = $request->validate([
            'LeverancierId' => 'required|integer',
            'DatumLevering' => 'required|date',
            'Aantal' => 'required|integer|min:1',
            'DatumEerstVolgendeLevering' => 'nullable|date',
            'Opmerking' => 'nullable|string|max:250'
        ]);

        // Use stored procedure on MySQL; for sqlite (tests) use Eloquent
        $driver = DB::connection()->getDriverName();
        if ($driver === 'sqlite' || app()->environment('testing')) {
            ProductPerLeverancier::create([
                'LeverancierId' => $data['LeverancierId'],
                'ProductId' => $productId,
                'DatumLevering' => $data['DatumLevering'],
                'Aantal' => $data['Aantal'],
                'DatumEerstVolgendeLevering' => $data['DatumEerstVolgendeLevering'] ?? null,
                'Opmerking' => $data['Opmerking'] ?? null,
                'IsActief' => 1,
            ]);
        } else {
            DB::select('CALL sp_CreateDelivery(?, ?, ?, ?, ?, ?)', [
                $data['LeverancierId'],
                $productId,
                $data['DatumLevering'],
                $data['Aantal'],
                $data['DatumEerstVolgendeLevering'] ?? null,
                $data['Opmerking'] ?? null
            ]);
        }

        return redirect()->route('magazijn.levering-info', $productId)->with('status', 'Levering toegevoegd.');
    }

    public function edit($productId, $id)
    {
        $product = Product::findOrFail($productId);
        $rows = DB::select('SELECT * FROM ProductPerLeverancier WHERE Id = ?', [$id]);
        if (empty($rows)) abort(404);
        $delivery = $rows[0];
        $driver = DB::connection()->getDriverName();
        if ($driver === 'sqlite' || app()->environment('testing')) {
            $leveranciers = Leverancier::all();
        } else {
            $leveranciers = DB::select('CALL sp_GetAllLeveranciers()');
        }
        return view('deliveries.edit', compact('product', 'delivery', 'leveranciers'));
    }

    public function update(Request $request, $productId, $id)
    {
        $data = $request->validate([
            'LeverancierId' => 'required|integer',
            'DatumLevering' => 'required|date',
            'Aantal' => 'required|integer|min:1',
            'DatumEerstVolgendeLevering' => 'nullable|date',
            'Opmerking' => 'nullable|string|max:250',
            'IsActief' => 'nullable'
        ]);

        $isActief = isset($data['IsActief']) ? 1 : 0;

        $driver = DB::connection()->getDriverName();
        if ($driver === 'sqlite' || app()->environment('testing')) {
            $delivery = ProductPerLeverancier::findOrFail($id);
            $delivery->update([
                'LeverancierId' => $data['LeverancierId'],
                'DatumLevering' => $data['DatumLevering'],
                'Aantal' => $data['Aantal'],
                'DatumEerstVolgendeLevering' => $data['DatumEerstVolgendeLevering'] ?? null,
                'Opmerking' => $data['Opmerking'] ?? null,
                'IsActief' => $isActief,
            ]);
        } else {
            DB::select('CALL sp_UpdateDelivery(?, ?, ?, ?, ?, ?, ?, ?)', [
                $id,
                $data['LeverancierId'],
                $productId,
                $data['DatumLevering'],
                $data['Aantal'],
                $data['DatumEerstVolgendeLevering'] ?? null,
                $data['Opmerking'] ?? null,
                $isActief
            ]);
        }

        return redirect()->route('magazijn.levering-info', $productId)->with('status', 'Levering bijgewerkt.');
    }

    public function destroy($productId, $id)
    {
        $driver = DB::connection()->getDriverName();
        if ($driver === 'sqlite' || app()->environment('testing')) {
            ProductPerLeverancier::destroy($id);
        } else {
            DB::select('CALL sp_DeleteDelivery(?)', [$id]);
        }
        return redirect()->route('magazijn.levering-info', $productId)->with('status', 'Levering verwijderd.');
    }
}
