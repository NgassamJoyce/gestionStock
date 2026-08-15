<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Facture extends Model {
    protected $table = 'factures';
    protected $primaryKey = 'codeFacture';

    protected $fillable = ['idVente', 'nomProd', 'dateVente', 'description', 'quantiteProduitVendu', 'prixVendu', 'prixTotal'];

    protected $casts = ['dateVente' => 'date'];

    public function vente()
    {
        return $this->belongsTo(Vente::class, 'idVente', 'idVente');
    }
}
