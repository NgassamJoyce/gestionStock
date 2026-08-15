<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('notifications', function (Blueprint $table) {
            $table->id('code');
            $table->string('message');
            $table->date('dateNotification');
            $table->enum('statut', ['lue', 'non lue', 'traitee']);
            
            $table->foreignId('codeProd')
                ->constrained('produits', 'codeProd')
                ->onDelete('cascade');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('notifications');
    }
};
