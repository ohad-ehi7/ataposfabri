<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Expense extends Model
{
    use HasFactory;

    protected $fillable = [
        'expense_code',
        'user_id',
        'currency_id',  
        'name',
        'description',
        'amount',
        'exchange_rate',    
    ];

   

    // Relation avec User
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
    
    // Relation avec Currency
    public function currency(): BelongsTo
    {
        return $this->belongsTo(Currency::class);
    }
    
}