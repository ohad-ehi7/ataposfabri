<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Service extends Model
{
    use HasFactory;

    protected $casts = [
    'price'       => 'float',
    'cost_price'  => 'float',
    'profit_margin' => 'float',
];

    protected $fillable = [
        'service_code',
        'currency_id',
        'user_id',
        'name',
        'price',
        'quantity',
        'cost_price',
        'profit_margin'
    ];

    /**
     * Get the currency that owns the service.
     */
    public function currency(): BelongsTo
    {
        return $this->belongsTo(Currency::class);
    }

    /**
     * Get the user that created the service.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    // Relation avec les items de vente
    public function saleItems()
    {
        return $this->hasMany(SaleItems::class);
    }
}
