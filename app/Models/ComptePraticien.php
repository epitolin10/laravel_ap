<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ComptePraticien extends Model
{
    use HasFactory;

    protected $table = 'compte_praticien';
    protected $primaryKey = 'id_compte_praticien';
    public $timestamps = false;

    public function praticien()
    {
        return $this->belongsTo(Praticien::class, 'id_praticien', 'id_praticien');
    }
    public function role()
    {
        return $this->belongsTo(Role::class, 'id_role', 'id_role');
    }
}