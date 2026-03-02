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
        Schema::create('sales', function (Blueprint $table) {
            $table->id();
            $table->uuid('payment_token')->unique();
            $table->integer('sale_code')->unique();
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade')->onUpdate('cascade');
            $table->foreignId('customer_id')->nullable()->constrained('customers')->onDelete('cascade')->onUpdate('cascade');
            $table->foreignId('currency_id')->constrained('currencies')->onDelete('cascade')->onUpdate('cascade');
            $table->decimal('total_items', 15, 2);
            $table->decimal('tax', 15, 2);
            $table->decimal('discount', 15, 2);
            $table->decimal('subtotal', 15, 2);
            $table->decimal('total', 15, 2);
            $table->decimal('total_profit', 15, 2)->default(0);
            $table->string('payment_method');
            $table->decimal('tendered_amount', 15, 2)->nullable();
            $table->tinyInteger('is_paid')->nullable()->default(0)->comment('0 : not paid, 1: paid');
            $table->decimal('amount_in_customer_currency', 15, 2)->nullable();
            $table->decimal('paid_in_customer_currency', 15, 2)->default(0);
            $table->decimal('rate_used_customer', 5, 2)->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('sales');
    }
};
