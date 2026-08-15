<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('rapports', function (Blueprint $table) {
            $table->id('idRapport');
            $table->date('dateGeneration');
            $table->string('nomRapport');
            $table->decimal('quantiteProdRecu', 10, 2)->nullable();
            $table->decimal('quantiteProdVendu', 10, 2)->nullable();
            $table->string('nomFournisseur')->nullable();
            $table->decimal('prixTotalVendu', 10, 2)->nullable();
            $table->string('nomProdRecu')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('rapports');
    }
};
