<?php

	use Illuminate\Database\Migrations\Migration;
	use Illuminate\Database\Schema\Blueprint;
	use Illuminate\Support\Facades\Schema;
    use Illuminate\Support\Facades\DB;

	return new class extends Migration
	{
		/**
			* Run the migrations.
			*/
		public function up(): void
		{
			Schema::create('departments', function (Blueprint $table) {
				$table->id();
				$table->string('department_code')->unique();
				$table->string('name')->unique();
				$table->string('description')->nullable();
				$table->timestamps();
			});

			// Ajouter des valeurs par défaut à la table roles
        DB::table('departments')->insert([
            ['id' => 1, 'department_code' => '382457834765', 'name' => 'Solution', 'description'=> 'Pour le Departement Solution'],
            
        ]);
		}

		/**
			* Reverse the migrations.
			*/
		public function down(): void
		{
			Schema::dropIfExists('departments');
		}
	};