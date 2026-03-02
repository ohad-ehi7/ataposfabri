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
        Schema::create('customers', function (Blueprint $table) {
            $table->id();
            $table->integer('code_customer')->unique();
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade')->onUpdate('cascade');
            $table->foreignId('currency_id')->constrained('currencies')->onDelete('cascade')->onUpdate('cascade');
            $table->string('first_name');
            $table->string('last_name');
            $table->string('nif_cin')->nullable()->unique();
            $table->string('phone')->unique();
            $table->decimal('limit_sale',15,2)->nullable()->default(0);
            $table->string('address')->nullable();
            $table->tinyInteger('is_active')->default(0)->comment('0:inactive, 1:active');
            $table->enum('payment_type', ['cash', 'cheque', 'virement'])->nullable();
            $table->decimal('amount_paid', 15, 2)->default(0);
            $table->decimal('balance', 15, 2)->default(0);
            $table->text('payment_details')->nullable();
            $table->decimal('cashback_balance', 15, 2)->nullable()->default(0)->comment('Solde de cashback disponible');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('customers');
    }
};
