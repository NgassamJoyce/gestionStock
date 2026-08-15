<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Produit extends Model {
    protected $table = 'produits';
    protected $primaryKey = 'codeProd';

    protected $fillable = [
        'nom', 'description', 'prixAchat', 'prixVente', 'image',
        'quantiteStock', 'dateEntree', 'dateSortie', 'motifSortie',
        'idcategorie', 'code_fournisseur',
    ];

    protected $casts = [
        'dateEntree' => 'date',
        'dateSortie' => 'date',
    ];

    public function categorie() {
        return $this->belongsTo(Categorie::class, 'idcategorie', 'idcategorie');
    }

    public function fournisseur() {
        return $this->belongsTo(Fournisseur::class, 'code_fournisseur', 'code_fournisseur');
    }

    public function ventes() {
        return $this->hasMany(Vente::class, 'codeProd', 'codeProd');
    }

    public function notifications() {
        return $this->hasMany(Notification::class, 'codeProd', 'codeProd');
    }
}
