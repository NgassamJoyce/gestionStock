<?php

namespace App\Http\Controllers;

use App\Models\Fournisseur;
use Illuminate\Http\Request;

class FournisseurController extends Controller {
    public function index()
    {
        return Fournisseur::withCount('produits')->get();
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'code_fournisseur' => 'required|string|unique:fournisseurs,code_fournisseur',
            'nom' => 'required|string|max:255',
            'email' => 'nullable|email',
            'telephone' => 'nullable|string|max:15',
            'adresse' => 'nullable|string',
        ]);

        return response()->json(Fournisseur::create($data), 201);
    }

    public function show(string $code)
    {
        return Fournisseur::with('produits')->findOrFail($code);
    }

    public function update(Request $request, string $code)
    {
        $fournisseur = Fournisseur::findOrFail($code);

        $data = $request->validate([
            'nom' => 'sometimes|required|string|max:255',
            'email' => 'nullable|email',
            'telephone' => 'nullable|string|max:15',
            'adresse' => 'nullable|string',
        ]);

        $fournisseur->update($data);

        return $fournisseur;
    }

    public function destroy(string $code)
    {
        $fournisseur = Fournisseur::findOrFail($code);

        if ($fournisseur->produits()->exists()) {
            return response()->json([
                'message' => 'Impossible de supprimer : ce fournisseur livre encore des produits référencés.',
            ], 422);
        }

        $fournisseur->delete();

        return response()->json(null, 204);
    }
}
