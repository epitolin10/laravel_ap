<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Praticien;

class GestionController extends Controller
{
    public static function MontrerPageGestion()
    {
        $praticiens = Praticien::with('salaire')->paginate(50);
        return view('gestion', compact('praticiens'));
    }
    //Affiche les infos d'un praticien quand on clique sur son nom
    public function showPraticien($id)
    {
        $praticiens = Praticien::with('salaire')->findOrFail($id);
        return view('gestion.show', compact('praticiens'));
    }
    public function modifierAnciennete(Request $request, $id)
    {
        $praticien = Praticien::findOrFail($id);
        $praticien->Anciennete = $request->input('anciennete');
        $praticien->save();

        return redirect()->route('gestion.show', ['id' => $id])->with('success', 'Ancienneté mise à jour avec succès.');
    }
}