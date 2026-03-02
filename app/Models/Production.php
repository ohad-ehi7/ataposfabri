<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Production extends Model
{
    protected $fillable = [
        'product_id',
        'recipe_name',
        'quantity_produced',
        'total_cost',
        'notes',
        'update_finished_stock',
        'user_id',
    ];

    protected $casts = [
        'quantity_produced' => 'float',
        'total_cost' => 'float',
        'update_finished_stock' => 'boolean',
    ];

    /**
     * Relation : une production concerne un produit
     */
    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }

    /**
     * Relation : une production est effectuée par un utilisateur
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Relation : une production utilise plusieurs ingrédients
     */
    public function productionIngredients(): HasMany
    {
        return $this->hasMany(ProductionIngredient::class);
    }

    /**
     * Relation : les ingrédients utilisés dans cette production
     */
    public function ingredients(): HasMany
    {
        return $this->hasMany(ProductionIngredient::class);
    }

    /**
     * Calcule le coût total de la production
     */
    public function calculateTotalCost(): float
    {
        return $this->productionIngredients->sum('total_cost');
    }
}
