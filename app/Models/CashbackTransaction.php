<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CashbackTransaction extends Model
{
    use HasFactory;

    protected $fillable = [
        'customer_id',
        'sale_id',
        'currency_id',
        'type_cashback',
        'amount',
        'balance_after',
        'transaction_date',
        'expiry_date',
        'description',
    ];

    /*
    |--------------------------------------------------------------------------
    | RELATIONS
    |--------------------------------------------------------------------------
    */

    // 🔹 Appartient à un client
    public function customer()
    {
        return $this->belongsTo(Customer::class);
    }

    // 🔹 Appartient à une vente (nullable)
    public function sale()
    {
        return $this->belongsTo(Sale::class);
    }

    // 🔹 Appartient à une devise
    public function currency()
    {
        return $this->belongsTo(Currency::class);
    }
}