<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Table des mouvements de stock
     * Traçabilité complète des entrées/sorties de stock
     * Utilisée pour les produits et les ingrédients
     */
    public function up(): void
    {
        Schema::create('stock_movements', function (Blueprint $table) {
            $table->id();
            $table->string('reference')->nullable(); // N° de mouvement (ex: BON-001)
            
            // Type de mouvement
            $table->enum('type', [
                'purchase',      // Achat/Entrée
                'sale',          // Vente/Sortie
                'adjustment',    // Ajustement inventaire
                'production',   // Production (entrée produit fini)
                'return',        // Retour client
                'loss',          // Perte/Écart
            ]);
            
            // Type de produit concerné (produit ou ingrédient)
            $table->enum('movable_type', ['product', 'ingredient']);
            $table->unsignedBigInteger('movable_id'); // ID du produit ou ingrédient
            
            $table->decimal('quantity', 15, 4); // Quantité mouvementée
            $table->decimal('unit_cost', 15, 4)->nullable(); // Coût unitaire au moment du mouvement
            $table->decimal('total_cost', 15, 4)->nullable(); // Coût total
            
            $table->foreignId('user_id')->constrained('users')->onDelete('restrict'); // Utilisateur
            $table->foreignId('currency_id')->constrained('currencies')->onDelete('restrict'); // Devise
            $table->decimal('exchange_rate', 15, 6)->default(1); // Taux de change utilisé
            
            $table->text('notes')->nullable(); // Notes/Observations
            $table->timestamps();
            
            // Index pour les performances
            $table->index(['movable_type', 'movable_id']);
            $table->index('type');
            $table->index('created_at');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('stock_movements');
    }
};
