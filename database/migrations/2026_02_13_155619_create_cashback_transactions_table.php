<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('cashback_transactions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('customer_id')->constrained('customers')->onDelete('cascade');
            $table->foreignId('sale_id')->nullable()->constrained('sales')->onDelete('set null'); // La vente liée (gain ou utilisation)
            $table->foreignId('currency_id')->constrained('currencies')->onUpdate('cascade')->onDelete('cascade');
            $table->enum('type_cashback', ['earned', 'used', 'expired', 'adjustment']); // Type de mouvement
            $table->decimal('amount', 15, 2); // Montant du mouvement (toujours positif)
            $table->decimal('balance_after', 15, 2); // Solde après cette transaction (optionnel mais pratique)
            $table->timestamp('transaction_date')->useCurrent(); // Date du mouvement
            $table->date('expiry_date')->nullable(); // Date d'expiration éventuelle
            $table->string('description')->nullable(); // Description libre
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('cashback_transactions');
    }
};
