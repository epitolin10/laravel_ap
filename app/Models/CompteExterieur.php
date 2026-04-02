<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CompteExterieur extends Model
{
    use HasFactory;

    protected $table = 'compte_exterieur'; // Assurez-vous que c'est bien le nom de votre table
    protected $primaryKey = 'id_Compte';
    public $timestamps = false;

    // J'ai retiré $foreignKey car ce n'est pas une propriété standard Eloquent
    // Eloquent gère les clés étrangères dans les méthodes de relation (belongsTo)

    protected $fillable = [
        'Nom',
        'Prenom',
        'Email',
        'mdp',
        'id_statusClient', // Minuscule 's' obligatoire ici !
        'Nom_Entreprise',
    ];

    public function StatusClient()
    {
        // Le 2ème paramètre est la clé étrangère dans CETTE table (compte_exterieur)
        // Le 3ème paramètre est la clé primaire dans l'AUTRE table (status_client)
        return $this->belongsTo(Status_Client::class, 'id_statusClient', 'id_StatusClient');
    }
}