<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class LeverancierController extends Controller
{
    public function index()
    {
        $leveranciers = DB::select('CALL sp_GetAllLeveranciers()');
        return view('leveranciers.index', ['leveranciers' => $leveranciers, 'title' => 'Leveranciers']);
    }

    public function create()
    {
        return view('leveranciers.create', ['title' => 'Nieuwe leverancier']);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'Naam' => 'required|string|max:60',
            'ContactPersoon' => 'required|string|max:60',
            'LeverancierNummer' => 'required|string|max:11|unique:Leverancier,LeverancierNummer',
            'Mobiel' => 'required|string|max:11',
            'Opmerking' => 'nullable|string|max:250'
        ]);

        DB::select('CALL sp_CreateLeverancier(?, ?, ?, ?, ?)', [$data['Naam'], $data['ContactPersoon'], $data['LeverancierNummer'], $data['Mobiel'], $data['Opmerking'] ?? null]);

        return redirect()->route('leveranciers.index')->with('status', 'Leverancier aangemaakt.');
    }

    public function edit($id)
    {
        $rows = DB::select('CALL sp_GetLeverancierById(?)', [$id]);
        if (empty($rows)) abort(404);
        $leverancier = $rows[0];
        return view('leveranciers.edit', ['leverancier' => $leverancier, 'title' => 'Leverancier bewerken']);
    }

    public function update(Request $request, $id)
    {
        $data = $request->validate([
            'Naam' => 'required|string|max:60',
            'ContactPersoon' => 'required|string|max:60',
            'LeverancierNummer' => 'required|string|max:11',
            'Mobiel' => 'required|string|max:11',
            'Opmerking' => 'nullable|string|max:250',
            'IsActief' => 'nullable'
        ]);

        $isActief = isset($data['IsActief']) ? 1 : 0;

        DB::select('CALL sp_UpdateLeverancier(?, ?, ?, ?, ?, ?, ?)', [$id, $data['Naam'], $data['ContactPersoon'], $data['LeverancierNummer'], $data['Mobiel'], $data['Opmerking'] ?? null, $isActief]);

        return redirect()->route('leveranciers.index')->with('status', 'Leverancier bijgewerkt.');
    }

    public function destroy($id)
    {
        DB::select('CALL sp_DeleteLeverancier(?)', [$id]);
        return redirect()->route('leveranciers.index')->with('status', 'Leverancier verwijderd.');
    }
}
