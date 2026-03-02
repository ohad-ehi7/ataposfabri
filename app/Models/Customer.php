<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Customer extends Model
{
    use HasFactory;

    protected $fillable = [
        'code_customer',
        'user_id',
        'currency_id', // Assurez-vous qu'il est bien présent
        'first_name',
        'last_name',
        'nif_cin',
        'phone',
        'limit_sale',
        'address',
        'is_active',
        'payment_type',
        'amount_paid',
        'balance',
        'payment_details',
        'cashback_balance',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
    public function sale()
    {
        return $this->hasMany(Sale::class);
    }
    public function saleReturn()
    {
        return $this->hasMany(SaleReturn::class);
    }

     public function currency() // Ajouter cette relation
    {
        return $this->belongsTo(Currency::class);
    }
    public function getFullNameAttribute()
{
    $lastName = strtoupper($this->last_name);

    // Découper les prénoms
    $firstNames = explode(' ', trim($this->first_name));

    if (count($firstNames) > 1) {
        $mainFirstName = $firstNames[0];

        // Récupérer les initiales des autres prénoms
        $initials = '';
        for ($i = 1; $i < count($firstNames); $i++) {
            $initials .= strtoupper(substr($firstNames[$i], 0, 1)) . '. ';
        }

        return $lastName . ' ' . strtoupper($mainFirstName) . ' ' . trim($initials);
    }

    return $lastName . ' ' . strtoupper($this->first_name);
}

public function cashbackTransactions()
{
    return $this->hasMany(CashbackTransaction::class);
}
}
