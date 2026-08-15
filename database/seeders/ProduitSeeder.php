<?php

namespace Database\Seeders;

use App\Models\Categorie;
use App\Models\Produit;
use Illuminate\Database\Seeder;

class ProduitSeeder extends Seeder {
    public function run(): void
    {
        $boissons = Categorie::where('nom', 'Boissons')->first();
        $hygiene = Categorie::where('nom', 'Hygiène')->first();
        $alimentation = Categorie::where('nom', 'Alimentation')->first();

        $produits = [
            ['nom' => 'Coca-Cola 1.5L', 'description' => 'Bouteille plastique', 'prixAchat' => 500, 'prixVente' => 700, 'image' => null, 'quantiteStock' => 145, 'dateEntree' => '2026-07-02', 'idcategorie' => $boissons->idcategorie, 'code_fournisseur' => 'FRS-001'],
            ['nom' => 'Savon Marseille', 'description' => 'Pain 200g', 'prixAchat' => 250, 'prixVente' => 400, 'image' => null, 'quantiteStock' => 18, 'dateEntree' => '2026-06-20', 'idcategorie' => $hygiene->idcategorie, 'code_fournisseur' => 'FRS-003'],
            ['nom' => 'Riz parfumé 25kg', 'description' => 'Sac de riz importé', 'prixAchat' => 15000, 'prixVente' => 17500, 'image' => null, 'quantiteStock' => 32, 'dateEntree' => '2026-07-10', 'idcategorie' => $alimentation->idcategorie, 'code_fournisseur' => 'FRS-003'],
        ];

        foreach ($produits as $produit) {
            Produit::create($produit);
        }
    }
}
