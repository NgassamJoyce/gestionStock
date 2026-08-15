<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('ventes', function (Blueprint $table) {
            $table->id('idVente');
            $table->foreignId('codeProd')
                ->constrained('produits', 'codeProd')
                ->onDelete('restrict');
                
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
        Schema::dropIfExists('ventes');
    }
};
