<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\MorphMany;

class Ingredient extends Model
{
    protected $fillable = [
        'name',
        'description',
        'unit_id',
        'currency_id',
        'cost_per_unit',
        'stock_quantity',
        'alert_threshold',
        'is_active',
    ];

    protected $casts = [
        'cost_per_unit' => 'float',
        'stock_quantity' => 'float',
        'alert_threshold' => 'float',
        'is_active' => 'boolean',
    ];

    /**
     * Relation : un ingrédient possède une unité de mesure
     */
    public function unit(): BelongsTo
    {
        return $this->belongsTo(Unit::class);
    }

    /**
     * Relation : un ingrédient possède une devise
     */
    public function currency(): BelongsTo
    {
        return $this->belongsTo(Currency::class);
    }

    /**
     * Relation : un ingrédient peut être utilisé dans plusieurs recettes
     */
    public function recipes(): HasMany
    {
        return $this->hasMany(Recipe::class);
    }

    /**
     * Relation : un ingrédient peut avoir plusieurs mouvements de stock
     */
    public function stockMovements(): MorphMany
    {
        return $this->morphMany(StockMovement::class, 'movable');
    }

    /**
     * Vérifie si le stock est en dessous du seuil d'alerte
     */
    public function isBelowThreshold(): bool
    {
        return $this->stock_quantity <= $this->alert_threshold;
    }

    /**
     * Met à jour le stock et calcule le coût moyen pondéré
     */
    public function updateStock(float $quantity, float $unitCost, string $type): void
    {
        if (in_array($type, ['purchase', 'return'])) {
            // Entrée en stock - calcul du coût moyen pondéré
            $currentTotal = $this->stock_quantity * $this->cost_per_unit;
            $newTotal = $quantity * $unitCost;
            $newQuantity = $this->stock_quantity + $quantity;
            
            if ($newQuantity > 0) {
                $this->cost_per_unit = ($currentTotal + $newTotal) / $newQuantity;
            }
            
            $this->stock_quantity = $newQuantity;
        } elseif (in_array($type, ['sale', 'loss'])) {
            // Sortie de stock
            $this->stock_quantity -= $quantity;
        }
        
        $this->save();
    }
}
