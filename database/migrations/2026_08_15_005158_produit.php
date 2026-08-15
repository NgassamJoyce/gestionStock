<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('produits', function (Blueprint $table) {
            $table->id('codeProd');
            $table->string('nom');
            $table->string('description')->nullable();
            $table->decimal('prixAchat', 10, 2);
            $table->decimal('prixVente', 10, 2);
            $table->string('image')->nullable();
            $table->decimal('quantiteStock', 10, 2)->unsigned()->default(0);
            $table->date('dateEntree')->nullable();
            $table->date('dateSortie')->nullable();
            $table->string('motifSortie')->nullable();

            $table->foreignId('idcategorie')
                ->constrained('categories', 'idcategorie')
                ->onDelete('restrict');

            $table->string('code_fournisseur')->nullable();
            $table->foreign('code_fournisseur')
                ->references('code_fournisseur')->on('fournisseurs')
                ->onDelete('set null');

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('produits');
    }
};
