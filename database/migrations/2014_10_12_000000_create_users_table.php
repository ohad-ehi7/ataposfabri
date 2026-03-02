<?php

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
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
		Schema::create('users', function (Blueprint $table) {
			$table->id();
			$table->string('email')->unique();
			$table->foreignId('role_id')->default(3)->constrained('roles')->onDelete('cascade')->onUpdate('cascade');
            $table->tinyInteger('status')->default(0)->comment('1:active, 0:inactive');
			$table->tinyInteger('is_delete')->default(0)->comment('0:not_deleted, 1:deleted');
			$table->timestamp('email_verified_at')->nullable();
			$table->string('password');
			$table->rememberToken();
			$table->timestamps();
		});


		DB::table('users')->insert([
			[
				
				'email' => 'superadmin@gmail.com',
				'password' => Hash::make('superadmin'),
				'role_id' => 1,
				'status' => 1,
				'is_delete' => 0,
				'created_at' => now(),
				'updated_at' => now(),
			],
			[
				
				'email' => 'admin@gmail.com',
				'password' => Hash::make('admin'),
				'role_id' => 2,
				'status' => 1,
				'is_delete' => 0,
				'created_at' => now(),
				'updated_at' => now(),
			],
			[
				
				'email' => 'cashier@gmail.com',
				'password' => Hash::make('cashier'),
				'role_id' => 3,
				'status' => 1,
				'is_delete' => 0,
				'created_at' => now(),
				'updated_at' => now(),
			],
			[
				
				'email' => 'devteamatalou@gmail.com',
				'password' => Hash::make('devteam'),
				'role_id' => 4,
				'status' => 1,
				'is_delete' => 0,
				'created_at' => now(),
				'updated_at' => now(),
			]
		]);

	}




	/**
	 * Reverse the migrations.
	 */
	public function down(): void
	{
		Schema::dropIfExists('users');
	}
};
