<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SortieStock extends Model
{
    protected $fillable = [
        'materiel_id',
        'quantite',
        'demandeur',
        'date_sortie',
        'observation'
    ];
}
