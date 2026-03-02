<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Notifications extends Model
{
	use HasFactory;

	protected $fillable = ['object', 'message', 'status' , 'notifiable_id','notifiable_type'];


	public function notifiable()
	{
		return $this->morphTo();
	}

	public function product()
	{

		return $this->hasMany(Product::class);
	}
	public function purchase()
	{

		return $this->hasMany(Purchase::class);
	}
}
