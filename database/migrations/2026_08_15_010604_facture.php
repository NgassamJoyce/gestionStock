<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('factures', function (Blueprint $table) {
            $table->id('codeFacture');
            $table->foreignId('idVente')
                ->constrained('ventes', 'idVente')
                ->onDelete('cascade');
                
            $table->string('nomProd');
            $table->date('dateVente');
            $table->string('description')->nullable();
            $table->integer('quantiteProduitVendu')->unsigned();
            $table->decimal('prixVendu', 10, 2);
            $table->decimal('prixTotal', 10, 2);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('factures');
    }
};
