<?php

namespace App\Http\Controllers;

use App\Models\Materiel;
use Illuminate\Http\Request;

class MaterielController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $materiels = Materiel::all();
        return view('materiels.index', compact('materiels'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('materiels.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'numero_ordre' => 'required',
            'date_inscription' => 'required',
            'designation_objet' => 'required',
            'nombre_objet' => 'required',
            'prix_unitaire' => 'required'
        ],[
            'numero_ordre.required' => 'Veuillez remplir le numéro d’ordre.',
            'date_inscription.required' => 'Veuillez remplir la date d’inscription.',
            'designation_objet.required' => 'Veuillez remplir la désignation.',
            'nombre_objet.required' => 'Veuillez remplir le nombre d’objets.',
            'prix_unitaire.required' => 'Veuillez remplir le prix unitaire.'
        ]);

        Materiel::create($request->all());
        return redirect()->route('materiels.index');
    }

    /**
     * Display the specified resource.
     */
    public function show(Materiel $materiel)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Materiel $materiel)
    {
        return view('materiels.edit', compact('materiel'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Materiel $materiel)
    {
        $materiel->update($request->all());
        return redirect()->route('materiels.index');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Materiel $materiel)
    {
        $materiel->delete();
        return back();
    }
}