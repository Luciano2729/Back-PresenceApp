<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pointage extends Model
{
    use HasFactory;
    
    protected $fillable = [
        'matricule',
        'observation',
        'date',
        'tab_id',
        'matiere',
        'mention',
        'parcours',
        'niveau',
        'groupe',
    ];

    /**
     * Les attributs qui doivent être castés à des types natifs.
     */
    protected $casts = [
        // 🔑 CHANGEMENT : Caster en datetime pour l'objet Carbon
        'date' => 'datetime', 
    ];
    
    // ... relations si nécessaires ...
}