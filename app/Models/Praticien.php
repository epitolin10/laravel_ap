<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Praticien extends Model
{
    use HasFactory;

    protected $table = 'praticien';
    protected $primaryKey = 'id_praticien';
    public $timestamps = false;

    public function salaire()
    {
        return $this->belongsTo(Salaire::class, 'id_salaire', 'id_salaire');
    }
}