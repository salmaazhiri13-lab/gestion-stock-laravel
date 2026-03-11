<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Materiel extends Model
{
    protected $fillable = [
        'numero_ordre',
        'date_inscription',
        'designation_objet',
        'provenance_etNumFacture',
        'nombre_objet',
        'affectation',
        'prix_unitaire',
        'date_radiation',
        'motif_radiation',
        'numero_pv',
        'observation'
    ];
    public function affectations()
    {
        return $this->hasMany(Affectation::class);
    }
    public function affectationsActives()
    {
        return $this->hasMany(Affectation::class);
    }
    public function disponible()
    {
        return $this->nombre_objet - $this->affectationsCount();
    }
}

