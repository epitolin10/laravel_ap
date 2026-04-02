<?php

namespace App\models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Notation extends Model{
    use HasFactory;

    protected $table = 'notation';

    protected $fillable = [
        'id_notation',
        'Note',
        'Commentaire_1',
        'Commentaire_2',
    ];

    public function Praticien()
    {
        return $this->belongsTo(Praticien::class, 'id_praticien', 'id_praticien');
    }
    public function CompteExterieur()
    {
        return $this->belongsTo(CompteExterieur::class, 'id_compte_exterieur', 'id_compte_exterieur');
    }
}