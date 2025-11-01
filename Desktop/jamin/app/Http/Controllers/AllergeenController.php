<?php

namespace App\Http\Controllers;

use App\Models\AllergeenModel;
use Illuminate\Http\Request;

class AllergeenController extends Controller
{
    private $allergeenModel;

    public function __construct()
    {
        $this->allergeenModel = new AllergeenModel();
    }

    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $allergenen = $this->allergeenModel->sp_GetAllAllergenen();

        return view('allergenen.index', [
            'title' => 'Allergenen',
            'allergenen' => $allergenen
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('allergenen.create', [
            'title' => 'Voeg een nieuwe allergeen toe'
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        echo "In ben in de store method";
        // dd($request->all());

        $data = $request->validate([
            'name' => 'required|string|max:50',
            'description' => 'required|string|max:255'
        ]);

        // dd($data);

        $newId = $this->allergeenModel->sp_CreateAllergeen(
            $data['name'],
            $data['description']
        );

        return redirect()->route('allergeen.index')
                         ->with('success', 'Het allergeen "' . $data['name'] . '" is succesvol toegevoegd!');
    }

    /**
     * Display the specified resource.
     */
    public function show(AllergeenModel $allergeenModel)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        $allergeen = $this->allergeenModel->sp_GetAllergeenById($id);
        
        if (!$allergeen) {
            return redirect()->route('allergeen.index')
                             ->with('error', 'Allergeen niet gevonden');
        }

        return view('allergenen.edit', [
            'title' => 'Bewerk Allergeen',
            'allergeen' => $allergeen
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $data = $request->validate([
            'name' => 'required|string|max:50',
            'description' => 'required|string|max:255'
        ]);

        $result = $this->allergeenModel->sp_UpdateAllergeen(
            $id,
            $data['name'],
            $data['description']
        );

        if ($result) {
            return redirect()->route('allergeen.index')
                             ->with('success', 'Het allergeen "' . $data['name'] . '" is succesvol bijgewerkt!');
        }

        return redirect()->route('allergeen.index')
                         ->with('error', 'Het allergeen kon niet worden bijgewerkt. Probeer het opnieuw.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $result = $this->allergeenModel->sp_DeleteAllergeen($id);

        if ($result > 0) {
            return redirect()->route('allergeen.index')
                             ->with('success', 'Het allergeen is succesvol verwijderd!');
        }

        return redirect()->route('allergeen.index')
                         ->with('error', 'Het allergeen kon niet worden verwijderd. Probeer het opnieuw.');
    }
}
