<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SaleReturn extends Model
{
    use HasFactory;
    protected $fillable = [
        'sale_return_code',
        'sale_id',
        'customer_id',
        'total_items',
        'tax',
        'discount',
        'subtotal',
        'total',
        'return_date',
        'return_reason',
        'status',
        'payment_method',
        'amount',
        'user_id'
    ];

    public function sale()
    {
        return $this->belongsTo(Sale::class);
    }
    public function user()
    {
        return $this->belongsTo(User::class);
    }
    public function customer()
    {
        return $this->belongsTo(Customer::class);
    }
    public function saleReturnItems()
    {
        return $this->hasMany(SaleReturnItem::class);
    }
}
