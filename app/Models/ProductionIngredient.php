<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ProductionIngredient extends Model
{
    protected $fillable = [
        'production_id',
        'ingredient_id',
        'quantity_used',
        'unit_cost',
        'total_cost',
    ];

    protected $casts = [
        'quantity_used' => 'float',
        'unit_cost' => 'float',
        'total_cost' => 'float',
    ];

    /**
     * Relation : un ingredient de production appartient à une production
     */
    public function production(): BelongsTo
    {
        return $this->belongsTo(Production::class);
    }

    /**
     * Relation : un ingredient de production concerne un ingrédient
     */
    public function ingredient(): BelongsTo
    {
        return $this->belongsTo(Ingredient::class);
    }

    /**
     * Calcule le coût total pour cet ingrédient
     */
    public function calculateTotalCost(): float
    {
        return $this->quantity_used * $this->unit_cost;
    }
}
