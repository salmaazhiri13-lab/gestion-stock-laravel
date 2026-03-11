<?php

namespace App\Http\Controllers;

use App\Models\Materiel;
use App\Models\SortieStock;
use Illuminate\Http\Request;

class SortieStockController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $materiels = Materiel::all();
        return view('stock.sortie', compact('materiels'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $materiel = Materiel::find($request->materiel_id);

        if($request->quantite > $materiel->nombre_objet){
            return redirect()->route('dashboard')->with('error','Quantité insuffisante');
        }

        $data = $request->all();
        $data['date_sortie'] = now(); 

        SortieStock::create($data);

        $materiel->nombre_objet -= $request->quantite;
        $materiel->save();

        return redirect()->route('dashboard')->with('success','Sortie enregistrée');
    }

    /**
     * Display the specified resource.
     */
    public function show(SortieStock $sortieStock)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(SortieStock $sortieStock)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, SortieStock $sortieStock)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(SortieStock $sortieStock)
    {
        //
    }
}