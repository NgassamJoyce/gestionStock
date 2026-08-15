<?php

namespace Database\Seeders;

use App\Models\Notification;
use App\Models\Produit;
use Illuminate\Database\Seeder;

class NotificationSeeder extends Seeder
{
    public function run(): void
    {
        $produitsEnAlerte = Produit::where('quantiteStock', '<=', 20)->get();

        foreach ($produitsEnAlerte as $produit) {
            Notification::create([
                'message' => "Stock critique : \"{$produit->nom}\" — il ne reste que {$produit->quantiteStock} unité(s).",
                'dateNotification' => now()->format('Y-m-d'),
                'statut' => 'non lue',
                'codeProd' => $produit->codeProd,
            ]);
        }
    }
}
