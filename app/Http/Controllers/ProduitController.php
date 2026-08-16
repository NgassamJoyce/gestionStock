<?php

namespace App\Http\Controllers;

use App\Models\Produit;
use Illuminate\Http\Request;

class ProduitController extends Controller {
    // GET /api/produits — liste tous les produits, avec leur catégorie et fournisseur
    public function index()
    {
        return Produit::with(['categorie', 'fournisseur'])->get();
    }

    // POST /api/produits — crée un nouveau produit
    public function store(Request $request)
    {
        $data = $request->validate([
            'nom' => 'required|string|max:255',
            'description' => 'nullable|string',
            'prixAchat' => 'required|numeric|min:0',
            'prixVente' => 'required|numeric|min:0',
            'quantiteStock' => 'required|integer|min:0',
            'idcategorie' => 'required|exists:categories,idcategorie',
            'code_fournisseur' => 'nullable|exists:fournisseurs,code_fournisseur',
        ]);

        $produit = Produit::create($data);

        return response()->json($produit, 201);
    }

    // GET /api/produits/{id} — affiche un seul produit
    public function show(string $id)
    {
        return Produit::with(['categorie', 'fournisseur'])->findOrFail($id);
    }

    // PUT /api/produits/{id} — modifie un produit existant
    public function update(Request $request, string $id)
    {
        $produit = Produit::findOrFail($id);

        $data = $request->validate([
            'nom' => 'sometimes|required|string|max:255',
            'description' => 'nullable|string',
            'prixAchat' => 'sometimes|required|numeric|min:0',
            'prixVente' => 'sometimes|required|numeric|min:0',
            'quantiteStock' => 'sometimes|required|integer|min:0',
            'idcategorie' => 'sometimes|required|exists:categories,idcategorie',
            'code_fournisseur' => 'nullable|exists:fournisseurs,code_fournisseur',
        ]);

        $produit->update($data);

        return $produit;
    }

    // DELETE /api/produits/{id} — supprime un produit
    public function destroy(string $id)
    {
        Produit::findOrFail($id)->delete();

        return response()->json(null, 204);
    }
}
