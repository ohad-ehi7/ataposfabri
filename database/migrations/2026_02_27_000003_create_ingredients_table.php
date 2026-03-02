<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Table des ingrédients (matières premières)
     * Ces ingrédients sont utilisés pour fabricar les produits manufactured
     */
    public function up(): void
    {
        Schema::create('ingredients', function (Blueprint $table) {
            $table->id();
            $table->string('name');           // Nom de l'ingrédient
            $table->string('description')->nullable(); // Description
            $table->foreignId('unit_id')->constrained('units')->onDelete('restrict'); // Unité de mesure
            $table->foreignId('currency_id')->constrained('currencies')->onDelete('restrict'); // Devise du coût
            $table->decimal('cost_per_unit', 15, 4)->default(0); // Coût par unité
            $table->decimal('stock_quantity', 15, 4)->default(0); // Quantité en stock
            $table->decimal('alert_threshold', 15, 4)->default(0); // Seuil d'alerte stock
            $table->boolean('is_active')->default(true); // Active/inactive
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('ingredients');
    }
};
