<?php

namespace App\Http\Controllers;

use App\Models\Facture;
use App\Models\Notification;
use App\Models\Produit;
use App\Models\Vente;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class VenteController extends Controller
{
    public function index()
    {
        return Vente::with('produit')->latest('dateVente')->get();
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'codeProd' => 'required|exists:produits,codeProd',
            'dateVente' => 'required|date',
            'description' => 'nullable|string',
            'quantiteProduitVendu' => 'required|integer|min:1',
        ]);

        return DB::transaction(function () use ($data) {
            $produit = Produit::lockForUpdate()->findOrFail($data['codeProd']);

            if ($produit->quantiteStock < $data['quantiteProduitVendu']) {
                abort(422, "Stock insuffisant : il ne reste que {$produit->quantiteStock} unité(s) de \"{$produit->nom}\".");
            }

            $prixTotal = $produit->prixVente * $data['quantiteProduitVendu'];

            $vente = Vente::create([
                'codeProd' => $produit->codeProd,
                'dateVente' => $data['dateVente'],
                'description' => $data['description'] ?? null,
                'quantiteProduitVendu' => $data['quantiteProduitVendu'],
                'prixVendu' => $produit->prixVente,
                'prixTotal' => $prixTotal,
            ]);

            $produit->decrement('quantiteStock', $data['quantiteProduitVendu']);

            Facture::create([
                'idVente' => $vente->idVente,
                'nomProd' => $produit->nom,
                'dateVente' => $vente->dateVente,
                'description' => $vente->description,
                'quantiteProduitVendu' => $vente->quantiteProduitVendu,
                'prixVendu' => $vente->prixVendu,
                'prixTotal' => $vente->prixTotal,
            ]);

            if ($produit->fresh()->quantiteStock <= 20) {
                Notification::create([
                    'message' => "Stock critique : \"{$produit->nom}\" — il ne reste que {$produit->fresh()->quantiteStock} unité(s).",
                    'dateNotification' => now()->format('Y-m-d'),
                    'statut' => 'non lue',
                    'codeProd' => $produit->codeProd,
                ]);
            }

            return response()->json($vente->load('produit'), 201);
        });
    }

    public function show(string $id)
    {
        return Vente::with('produit')->findOrFail($id);
    }
}
