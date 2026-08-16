<?php

namespace App\Http\Controllers;

use App\Models\Categorie;
use Illuminate\Http\Request;

class CategorieController extends Controller {
    public function index()
    {
        return Categorie::withCount('produits')->get();
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'nom' => 'required|string|max:255',
            'description' => 'nullable|string',
            'img_couv' => 'nullable|string',
        ]);

        return response()->json(Categorie::create($data), 201);
    }

    public function show(string $id)
    {
        return Categorie::with('produits')->findOrFail($id);
    }

    public function update(Request $request, string $id)
    {
        $categorie = Categorie::findOrFail($id);

        $data = $request->validate([
            'nom' => 'sometimes|required|string|max:255',
            'description' => 'nullable|string',
            'img_couv' => 'nullable|string',
        ]);

        $categorie->update($data);

        return $categorie;
    }

    public function destroy(string $id)
    {
        $categorie = Categorie::findOrFail($id);

        if ($categorie->produits()->exists()) {
            return response()->json([
                'message' => 'Impossible de supprimer : des produits sont encore rattachés à cette catégorie.',
            ], 422);
        }

        $categorie->delete();

        return response()->json(null, 204);
    }
}
