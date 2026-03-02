<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Table de liaison productions ↔ ingrédients
     * Enregistre les ingrédients utilisés pour chaque production
     */
    public function up(): void
    {
        Schema::create('production_ingredients', function (Blueprint $table) {
            $table->id();
            $table->foreignId('production_id')->constrained('productions')->onDelete('cascade');
            $table->foreignId('ingredient_id')->constrained('ingredients')->onDelete('cascade');
            $table->decimal('quantity_used', 15, 4); // Quantité utilisée
            $table->decimal('unit_cost', 15, 4)->nullable(); // Coût unitaire au moment de la production
            $table->decimal('total_cost', 15, 4)->nullable(); // Coût total pour cet ingrédient
            $table->timestamps();
            
            $table->index('production_id');
            $table->index('ingredient_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('production_ingredients');
    }
};
