<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Materiel;

class RapportController extends Controller
{
    public function etatStock()
    {
        $materiels = Materiel::all();
        return view('rapports.stock', compact('materiels'));
    }
}
