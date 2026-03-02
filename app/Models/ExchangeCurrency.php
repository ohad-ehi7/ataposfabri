<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ExchangeCurrency extends Model
{
	use HasFactory;
	protected $fillable = ['code', 'user_id', 'currency_id', 'exchange_rate_id', 'customer_fullname', 'type_exchange', 'exchange_amount', 'equivalent_amount','exchange_value'];

	public function user()
	{
		return $this->belongsTo(User::class);
	}
	public function exchangeRate()
	{
		return $this->belongsTo(ExchangeRate::class);
	}
	public function currency()
	{
		return $this->belongsTo(Currency::class);
	}
	public function customer()
	{
		return $this->belongsTo(Customer::class);
	}
}
