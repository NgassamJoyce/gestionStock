<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Notification extends Model
{
    protected $table = 'notifications';
    protected $primaryKey = 'code';

    protected $fillable = ['message', 'dateNotification', 'statut', 'codeProd'];

    protected $casts = ['dateNotification' => 'date'];

    public function produit()
    {
        return $this->belongsTo(Produit::class, 'codeProd', 'codeProd');
    }
}
