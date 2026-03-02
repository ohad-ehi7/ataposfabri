<?php
	namespace App\Models;

	use App\Models\Product;
	use App\Models\Category;

	use Illuminate\Database\Eloquent\Model;
	use Illuminate\Database\Eloquent\Factories\HasFactory;

	class Department extends Model
	{
		use HasFactory;

		protected $fillable = [
			'department_code', 'name','description'
		];


		public function employee()
		{
			return $this->hasMany(Employee::class);
		}


	}