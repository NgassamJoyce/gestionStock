<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Fournisseur extends Model
{
    protected $table = 'fournisseurs';
    protected $primaryKey = 'code_fournisseur';
    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = ['code_fournisseur', 'nom', 'email', 'telephone', 'adresse'];

    public function produits()
    {
        return $this->hasMany(Produit::class, 'code_fournisseur', 'code_fournisseur');
    }
}
