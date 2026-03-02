<?php

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

return new class extends Migration
{
	/**
	 * Run the migrations.
	 */
	public function up(): void
	{
		Schema::create('currencies', function (Blueprint $table) {
			$table->id();
			$table->foreignId('user_id')->constrained('users')->onDelete('cascade')->onUpdate('cascade');
			$table->string('currency_name')->unique();
			$table->string('currency_abbrv')->unique();
			$table->timestamps();
		});

		DB::table('currencies')->insert([
			[
				'user_id' => '1',
				'currency_name' => 'Gourdes',
				'currency_abbrv' => 'HTG',
				'created_at' => now(),
				'updated_at' => now(),
			],
			[
				'user_id' => '2',
				'currency_name' => 'Dollars',
				'currency_abbrv' => 'USD',
				'created_at' => now(),
				'updated_at' => now(),
			],
		]);
	}

	/**
	 * Reverse the migrations.
	 */
	public function down(): void
	{
		Schema::dropIfExists('currencies');
	}
};
