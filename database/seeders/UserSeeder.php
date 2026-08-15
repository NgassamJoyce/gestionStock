<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder {
    public function run(): void {
        User::create([
            'code_utilisateur' => 'U-001',
            'nom' => 'Ngassam',
            'prenom' => 'Joyce',
            'email' => 'admin@gmail.com',
            'password' => Hash::make('admin123'),
            'telephone' => '699000000',
            'adresse' => 'Yaoundé',
            'role' => 'Administrateur',
        ]);
    }
}
