<?php

use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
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
		Schema::create('employees', function (Blueprint $table) {
			$table->id();
			$table->foreignId('user_id')->constrained('users')->onDelete('cascade')->onUpdate('cascade');
			$table->foreignId('department_id')->constrained('departments')->onDelete('cascade')->onUpdate('cascade');
			$table->string('fname');
			$table->string('lname');
			$table->string('birthday');
			$table->string('ssn_id')->nullable()->unique();
			$table->bigInteger('phone');
			$table->string('address');
			$table->string('city')->nullable();
			$table->string('state')->nullable();
			$table->string('zip_code')->nullable();
			$table->timestamps();
		});


		DB::table('employees')->insert([
			[
				'user_id' => 1,
				'department_id' => 1 ,
				'fname' => 'Super',
				'lname' => 'Atalou',
				'birthday' => '1990-01-01',
				'ssn_id' => '123456789',
				'phone' => '9' . rand(100000000, 999999999),
				'address' => '123 Main Street',
				'city' => 'New York',
				'state' => 'NY',
				'zip_code' => '10001',
				'created_at' => Carbon::now(),
				'updated_at' => Carbon::now(),
			],
			[
				'user_id' => 2,
				'department_id' => 1 ,
				'fname' => 'Admin',
				'lname' => 'Atalou',
				'birthday' => '1990-01-01',
				'ssn_id' => '7234523123',
				'phone' => '9' . rand(100000000, 999999999),
				'address' => '123 Main Street',
				'city' => 'New York',
				'state' => 'NY',
				'zip_code' => '10001',
				'created_at' => Carbon::now(),
				'updated_at' => Carbon::now(),
			],[
				'user_id' => 3,
				'department_id' => 1 ,
				'fname' => 'Cashier',
				'lname' => 'Atalou',
				'birthday' => '1990-01-01',
				'ssn_id' => '452346789',
				'phone' => '9' . rand(100000000, 999999999),
				'address' => '123 Main Street',
				'city' => 'New York',
				'state' => 'NY',
				'zip_code' => '10001',
				'created_at' => Carbon::now(),
				'updated_at' => Carbon::now(),
			],
			[
				'user_id' => 4,
				'department_id' => 1 ,
				'fname' => 'Devteam',
				'lname' => 'Atalou',
				'birthday' => '1997-01-01',
				'ssn_id' => '23456789',
				'phone' => '9' . rand(100000000, 999999999),
				'address' => '123 Main Street',
				'city' => 'New York',
				'state' => 'NY',
				'zip_code' => '10001',
				'created_at' => Carbon::now(),
				'updated_at' => Carbon::now(),
			],

		]);
	}

	/**
	 * Reverse the migrations.
	 */
	public function down(): void
	{
		Schema::dropIfExists('employees');
	}
};
