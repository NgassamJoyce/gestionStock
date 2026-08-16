<?php

namespace App\Http\Controllers;

use App\Models\Facture;

class FactureController extends Controller
{
    public function index()
    {
        return Facture::with('vente')->latest('dateVente')->get();
    }

    public function show(string $id)
    {
        return Facture::with('vente')->findOrFail($id);
    }
}
