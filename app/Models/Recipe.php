<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Recipe extends Model
{
    protected $fillable = [
        'product_id',
        'name',
        'ingredient_id',
        'quantity',
    ];

    protected $casts = [
        'quantity' => 'float',
    ];

    /**
     * Relation : une recette appartient à un produit
     */
    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }

    /**
     * Relation : une recette utilise un ingrédient
     */
    public function ingredient(): BelongsTo
    {
        return $this->belongsTo(Ingredient::class);
    }

    /**
     * Calcule le coût de cet ingrédient dans la recette
     * @return float Coût en devise de référence
     */
    public function getCostInReferenceCurrency(float $exchangeRate = 1): float
    {
        return $this->quantity * $this->ingredient->cost_per_unit * $exchangeRate;
    }
}
