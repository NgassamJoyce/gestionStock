<?php

namespace Database\Seeders;

use App\Models\Fournisseur;
use Illuminate\Database\Seeder;

class FournisseurSeeder extends Seeder
{
    public function run(): void
    {
        $fournisseurs = [
            ['code_fournisseur' => 'FRS-001', 'nom' => 'SABC Distribution', 'email' => 'contactsab@gmail.com', 'telephone' => '699001122', 'adresse' => 'Emana, Yaounde'],
            ['code_fournisseur' => 'FRS-002', 'nom' => 'Cimencam Fournitures', 'email' => 'ventecimencam@gmail.com', 'telephone' => '677445566', 'adresse' => 'Essos, Yaounde'],
            ['code_fournisseur' => 'FRS-003', 'nom' => 'Groupe Fokou', 'email' => 'profokou@gmail.com', 'telephone' => '655223344', 'adresse' => 'Akwa, Douala'],
            
        ];

        foreach ($fournisseurs as $fournisseur) {
            Fournisseur::create($fournisseur);
        }
    }
}
