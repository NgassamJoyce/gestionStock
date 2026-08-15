<?php

namespace Database\Seeders;

use App\Models\Categorie;
use Illuminate\Database\Seeder;

class CategorieSeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            ['nom' => 'Boissons', 'description' => 'Sodas, jus, eaux minérales', 'img_couv' => ''],
            ['nom' => 'Hygiène', 'description' => 'Savons, dentifrices, produits de soin', 'img_couv' => ''],
            ['nom' => 'Alimentation', 'description' => 'Riz, huile, conserves, épicerie', 'img_couv' => ''],
            ['nom' => 'Outils', 'description' => 'Outils et fournitures diverses', 'img_couv' => ''],
        ];

        foreach ($categories as $categorie) {
            Categorie::create($categorie);
        }
    }
}
