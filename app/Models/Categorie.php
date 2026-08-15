<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Categorie extends Model
{
    protected $table = 'categories';
    protected $primaryKey = 'idcategorie';

    protected $fillable = ['nom', 'description', 'img_couv'];

    public function produits()
    {
        return $this->hasMany(Produit::class, 'idcategorie', 'idcategorie');
    }
}
