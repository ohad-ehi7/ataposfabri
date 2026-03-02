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
		Schema::create('exchange_rates', function (Blueprint $table) {
			$table->id();
			$table->foreignId('user_id')->constrained('users')->onDelete('cascade')->onUpdate('cascade');
			$table->foreignId('currency_id')->constrained('currencies')->onDelete('cascade')->onUpdate('cascade');
			$table->decimal('rate_buying', 5, 2);
			$table->decimal('rate_sale', 5, 2);
			$table->timestamps();
		});
	}

	/**
	 * Reverse the migrations.
	 */
	public function down(): void
	{
		Schema::dropIfExists('exchange_rates');
	}
};
