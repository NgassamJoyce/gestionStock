<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\CategorieController;
use App\Http\Controllers\FactureController;
use App\Http\Controllers\FournisseurController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\ProduitController;
use App\Http\Controllers\VenteController;
use Illuminate\Support\Facades\Route;

// Routes publiques
Route::post('login', [AuthController::class, 'login']);

// Routes protégées — token requis
Route::middleware('auth:sanctum')->group(function () {
    Route::post('logout', [AuthController::class, 'logout']);
    Route::get('me', [AuthController::class, 'me']);

    // Produits : consultables par tous les rôles connectés, modifiables par Admin + Gestionnaire
    Route::get('produits', [ProduitController::class, 'index']);
    Route::get('produits/{id}', [ProduitController::class, 'show']);
    Route::middleware('role:Administrateur,GestionnaireStock')->group(function () {
        Route::post('produits', [ProduitController::class, 'store']);
        Route::put('produits/{id}', [ProduitController::class, 'update']);
        Route::delete('produits/{id}', [ProduitController::class, 'destroy']);
    });

    // Catégories, Fournisseurs et Notifications : réservés à Admin + Gestionnaire
    Route::middleware('role:Administrateur,GestionnaireStock')->group(function () {
        Route::apiResource('categories', CategorieController::class);
        Route::apiResource('fournisseurs', FournisseurController::class);
        Route::get('notifications', [NotificationController::class, 'index']);
        Route::patch('notifications/{id}/lue', [NotificationController::class, 'markAsRead']);
    });

    // Ventes et Factures : Admin + Caissière
    Route::middleware('role:Administrateur,Caissiere')->group(function () {
        Route::apiResource('ventes', VenteController::class)->only(['index', 'store', 'show']);
        Route::apiResource('factures', FactureController::class)->only(['index', 'show']);
    });
});