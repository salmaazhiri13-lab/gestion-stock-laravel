<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Affectation extends Model
{
    protected $fillable = [
        'materiel_id',
        'personne',
        'date_affectation'
    ];

    public function materiel()
    {
        return $this->belongsTo(Materiel::class);
    }
}