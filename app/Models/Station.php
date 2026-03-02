<?php
 namespace App\Models;

	use Illuminate\Database\Eloquent\Factories\HasFactory;
	use Illuminate\Database\Eloquent\Model;

	class Station extends Model
	{
		use HasFactory;

		protected $fillable = ['ip_address', 'station_number', 'last_seen_at', 'is_online' ];


		public function User()
		{
			return $this->hasMany(User::class);
		}
	}