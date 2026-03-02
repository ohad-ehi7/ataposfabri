<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Currency extends Model
{
	use HasFactory;

	protected $fillable = ['user_id','currency_name', 'currency_abbrv'];

	public function user()
	{
		return $this->belongsTo(User::class, 'user_id');
	}

	public function product()
	{
		return $this->hasMany(Product::class);
	}

	public function exchangeRate()
	{
		return $this->hasMany(ExchangeRate::class);
	}

	public function expense()
	{
		return $this->hasMany(Expense::class);
	}
	public function service()
	{
		return $this->hasMany(Service::class);
	}
	public function sale()
	{
		return $this->hasMany(Sale::class);
	}
	 public function purchases()
    {
        return $this->hasMany(Purchase::class);
    }
	public function customer()
    {
        return $this->hasMany(Customer::class);
    }
	public function cashbackTransactions()
{
    return $this->hasMany(CashbackTransaction::class);
}
}
