<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\CompteExterieur;

class CompteExterieurController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $compteexterieurs = CompteExterieur::all();

        return response()->json($compteexterieurs);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validatedData = $request->validate([
            'Nom' => 'required|string|max:255',
            'Prenom' => 'required|string|max:255',
            'Email' => 'required|string|email|max:255|unique:compte_exterieur',
            'mdp' => 'required|string|min:4',
            'id_statusClient' => 'required|integer',
            'Nom_Entreprise' => 'nullable|string|max:255',
        ]);

        // Si Nom_Entreprise est null (à cause du middleware ConvertEmptyStringsToNull), on le remet à chaîne vide
        // car la base de données n'accepte pas NULL (NOT NULL constraint)
        if (!isset($validatedData['Nom_Entreprise']) || $validatedData['Nom_Entreprise'] === null) {
            $validatedData['Nom_Entreprise'] = '';
        }

        $validatedData['mdp'] = bcrypt($validatedData['mdp']);

        $compteExterieur = CompteExterieur::create($validatedData);

        return response()->json($compteExterieur, 201);
    }

    /**
     * Display the specified resource.
     */
    public function show($id)
    {
        $compteexterieur = CompteExterieur::find($id);

        if (!$compteexterieur) {
            return response()->json(['message' => 'Compte Exterieur non trouvé'], 404);
        }

        return response()->json($compteexterieur);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
