<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ExchangeRate extends Model
{
	use HasFactory;

	protected $fillable = ['user_id', 'currency_id', 'rate_buying', 'rate_sale'];




	public function user()
	{
		return $this->belongsTo(User::class, 'user_id');
	}

	public function currency()
	{
		return $this->belongsTo(currency::class, 'currency_id');
	}
}
