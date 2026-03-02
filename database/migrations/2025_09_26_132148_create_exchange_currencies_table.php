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
		Schema::create('exchange_currencies', function (Blueprint $table) {
			$table->id();
			$table->string('code')->unique();
			$table->foreignId('user_id')->constrained('users')->onDelete('cascade')->onUpdate('cascade');
			$table->foreignId('currency_id')->constrained('currencies')->onDelete('cascade')->onUpdate('cascade');
			$table->foreignId('exchange_rate_id')->constrained('exchange_rates')->onDelete('cascade')->onUpdate('cascade');
			$table->decimal('exchange_value', 20, 2);
			$table->string('customer_fullname');
			$table->tinyInteger('type_exchange')->comment('1:Achat, 2:Vente');
			$table->decimal('exchange_amount', 20, 2);
			$table->decimal('equivalent_amount', 20, 2);
			$table->timestamps();
		});
	}

	/**
	 * Reverse the migrations.
	 */
	public function down(): void
	{
		Schema::dropIfExists('exchange_currencies');
	}
};
