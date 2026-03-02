<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Table des recettes - liaison produit manufactured ↔ ingrédients
     * Définit les quantités d'ingrédients nécessaires pour fabricar un produit
     */
    public function up(): void
    {
        Schema::create('recipes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('product_id')->constrained('products')->onDelete('cascade'); // Produit fabriqués
            $table->foreignId('ingredient_id')->constrained('ingredients')->onDelete('cascade'); // Ingrédient
            $table->decimal('quantity', 15, 4); // Quantité nécessaire de l'ingrédient
            $table->timestamps();
            
            // Contrainte d'unicité pour éviter les doublons (un ingrédient par recette)
            $table->unique(['product_id', 'ingredient_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('recipes');
    }
};
