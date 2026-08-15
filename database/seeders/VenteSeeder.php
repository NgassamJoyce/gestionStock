<?php

namespace Database\Seeders;

use App\Models\Produit;
use App\Models\Vente;
use Illuminate\Database\Seeder;

class VenteSeeder extends Seeder
{
    public function run(): void
    {
        $coca = Produit::where('nom', 'Coca-Cola 1.5L')->first();
        $riz = Produit::where('nom', 'Riz parfumé 25kg')->first();

        $ventes = [
            ['codeProd' => $coca->codeProd, 'dateVente' => '2026-08-13', 'quantiteProduitVendu' => 6, 'prixVendu' => $coca->prixVente, 'prixTotal' => $coca->prixVente * 6],
            ['codeProd' => $riz->codeProd, 'dateVente' => '2026-08-13', 'quantiteProduitVendu' => 2, 'prixVendu' => $riz->prixVente, 'prixTotal' => $riz->prixVente * 2],
        ];

        foreach ($ventes as $vente) {
            Vente::create($vente);
        }
    }
}
