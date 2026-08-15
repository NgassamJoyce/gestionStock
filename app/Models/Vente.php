<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Vente extends Model {
    protected $table = 'ventes';
    protected $primaryKey = 'idVente';

    protected $fillable = ['codeProd', 'dateVente', 'description', 'quantiteProduitVendu', 'prixVendu', 'prixTotal'];

    protected $casts = ['dateVente' => 'date'];

    public function produit()
    {
        return $this->belongsTo(Produit::class, 'codeProd', 'codeProd');
    }

    public function factures()
    {
        return $this->hasMany(Facture::class, 'idVente', 'idVente');
    }
}
