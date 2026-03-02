<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Table des productions - enregistre les fabrications de produits
     */
    public function up(): void
    {
        Schema::create('productions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('product_id')->constrained('products')->onDelete('cascade'); // Produit fabricado
            $table->decimal('quantity_produced', 15, 4); // Quantité produite
            $table->decimal('total_cost', 15, 4)->nullable(); // Coût total de production
            $table->text('notes')->nullable(); // Notes
            $table->boolean('update_finished_stock')->default(false); // Mettre à jour le stock du produit fini
            $table->foreignId('user_id')->constrained('users')->onDelete('restrict'); // Utilisateur
            $table->timestamps();
            
            $table->index('product_id');
            $table->index('created_at');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('productions');
    }
};
