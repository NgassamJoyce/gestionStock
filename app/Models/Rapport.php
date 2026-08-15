<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Rapport extends Model {
    protected $table = 'rapports';
    protected $primaryKey = 'idRapport';

    protected $fillable = [
        'dateGeneration', 'nomRapport', 'quantiteProdRecu',
        'quantiteProdVendu', 'nomFournisseur', 'prixTotalVendu', 'nomProdRecu',
    ];

    protected $casts = ['dateGeneration' => 'date'];
}
