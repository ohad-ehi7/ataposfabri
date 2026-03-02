<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
	use HasApiTokens, HasFactory, Notifiable;

	/**
	 * The attributes that are mass assignable.
	 *
	 * @var array<int, string>
	 */
	protected $fillable = ['email', 'role_id',  'password', 'status', 'is_delete'];


	public function sale()
	{
		return $this->hasMany(Sale::class);
	}

	public function employee()
	{
		return $this->hasOne(Employee::class);
	}

	public function Station()
	{
		return $this->hasOne(Station::class);
	}

	public function customer()
	{
		return $this->hasMany(Customer::class);
	}

	public function currency()
	{
		return $this->hasMany(Currency::class);
	}

	public function exchangeRate()
	{
		return $this->hasMany(ExchangeRate::class);
	}
	public function saleReturn()
	{
		return $this->hasMany(SaleReturn::class);
	}

	public function role()
	{
		// Utilisez 'role_id' si c'est le nom de la colonne, sinon 'role'
		return $this->belongsTo(Role::class,);
	}

	public function expense()
	{
		return $this->hasMany(Expense::class);
	}

	public function service()
	{
		return $this->hasMany(Service::class);
	}
	/**
	 * The attributes that should be hidden for serialization.
	 *
	 * @var array<int, string>
	 */
	protected $hidden = [
		'password',
		'remember_token',
	];


	/**
	 * The attributes that should be cast.
	 *
	 * @var array<string, string>
	 */
	protected $casts = [
		'email_verified_at' => 'datetime',
	];
}
