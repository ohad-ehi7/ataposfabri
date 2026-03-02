<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Supplier extends Model
{
	use HasFactory;

	protected $fillable = ['fullname', 'phone', 'email', 'about', 'address'];
	public function purchases()
	{
		return $this->hasMany(Purchase::class);
	}
	public function purchaseReturns()
	{
		return $this->hasMany(PurchaseReturn::class);
	}
}
