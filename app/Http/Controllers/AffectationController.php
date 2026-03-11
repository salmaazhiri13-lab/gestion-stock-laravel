<?php

namespace App\Http\Controllers;

use App\Models\Materiel;
use App\Models\Affectation;
use Illuminate\Http\Request;

class AffectationController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $affectations = Affectation::with('materiel')->get();

        return view('affectations.index', compact('affectations'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create() 
    {
        $materiels = Materiel::all()->filter(function($materiel){
            return $materiel->nombre_objet > $materiel->affectationsActives()->count();
        });
        return view('affectations.create', compact('materiels'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $data = $request->all();
        $data['date_affectation'] = now(); 

        Affectation::create($data);

        return redirect()->route('affectations.index')
                         ->with('success', 'Affectation enregistrée avec succès !');
    }

    /**
     * Display the specified resource.
     */
    public function show(Affectation $affectation)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
/**
 * Show the form for editing the specified resource.
 */
    public function edit(Affectation $affectation)
    {
        $materiels = Materiel::whereDoesntHave('affectations')
                            ->orWhere('id', $affectation->materiel_id)
                            ->get();

        return view('affectations.edit', compact('affectation', 'materiels'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Affectation $affectation)
    {
        $request->validate([
            'materiel_id' => 'required|exists:materiels,id',
            'personne' => 'required|string|max:255',
        ]);

        $affectation->update([
            'materiel_id' => $request->materiel_id,
            'personne' => $request->personne,
            
        ]);

        return redirect()->route('affectations.index')
                        ->with('success', 'Affectation modifiée avec succès !');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Affectation $affectation)
    {
        $affectation->delete();
        return back()->with('success', 'Affectation supprimée avec succès !');
    }
}