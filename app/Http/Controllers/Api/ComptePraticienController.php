<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\ComptePraticien;

class ComptePraticienController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $comptepraticiens = ComptePraticien::all();

        return response()->json($comptepraticiens);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show($id)
    {
        $comptepraticien = ComptePraticien::find($id);

        if (!$comptepraticien) {
            return response()->json(['message' => 'Compte Praticien non trouvé'], 404);
        }

        return response()->json($comptepraticien);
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
