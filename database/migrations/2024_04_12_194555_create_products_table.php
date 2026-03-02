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
		Schema::create('products', function (Blueprint $table) {
			$table->id();
            $table->foreignId('subcategory_id')->constrained('sub_categories')->onDelete('cascade')->onUpdate('cascade');
			$table->foreignId('currency_id')->constrained('currencies')->onUpdate('cascade')->onDelete('cascade');
            $table->string('barcode')->nullable()->unique();
			$table->string('product_name');
			$table->string('product_description')->nullable();
			$table->unsignedInteger('quantity')->default(0);
			$table->decimal('avrg_cost', 15, 2);
			$table->decimal('tax', 15, 2)->nullable();
			$table->decimal('profit_margin', 15, 2)->nullable();
            $table->decimal('price', 15, 2);
			$table->unsignedInteger('alert_threshold')->default(0);
			$table->date('date_expiration')->nullable();
			$table->timestamps();
		});
	}

	/**
	 * Reverse the migrations.
	 */
	public function down(): void
	{
		Schema::dropIfExists('products');
	}
};
