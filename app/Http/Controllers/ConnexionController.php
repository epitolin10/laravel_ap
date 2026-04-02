<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Connexion;  // ton modèle

class ConnexionController extends Controller
{
    public function login(Request $request)
    {
        $pseudo = $request->Pseudo;
        $password = $request->password;

        $user = Connexion::where('login', $pseudo)
                         ->where('mdp', $password)
                         ->first();

        if (!$user) {
            return back()->withErrors(['login' => 'Pseudo ou mot de passe incorrect']);
        }

        // Enregistrer l'utilisateur en session
        session(['user' => $user]);

        return redirect()->route('gestion.index');
    }

    public function logout()
    {
        session()->forget('user');
        return redirect()->route('login');
    }
}