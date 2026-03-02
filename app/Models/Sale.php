<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Sale extends Model
{
    use HasFactory;

    protected $fillable = [
        'payment_token',
        'sale_code',
        'total_items',
        'tax',
        'discount',
        'subtotal',
        'total',
        'payment_method',
        'tendered_amount',
        'sale_date',
        'sale_time',
        'user_id',
        'customer_id',
        'currency_id',
        'rate_Buying_used',
        'is_paid',
        'rate_used_customer',
        'paid_in_customer_currency',
        'amount_in_customer_currency',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function saleItems()
    {
        return $this->hasMany(SaleItems::class);
    }

    public function customer()
    {
        return $this->belongsTo(Customer::class);
    }

    public function saleReturn()
    {
        return $this->hasMany(SaleReturn::class);

    }

    public function currency()
    {
        return $this->belongsTo(Currency::class);
    }

    public function cashbackTransactions()
{
    return $this->hasMany(CashbackTransaction::class);
}
}
