<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\MorphTo;

class StockMovement extends Model
{
    /**
     * Morph map pour les relations polymorphiques
     * Esto permet d'utiliser des noms courts dans la base de données
     */
    protected $morphMap = [
        'product' => Product::class,
        'ingredient' => Ingredient::class,
    ];

    protected $fillable = [
        'reference',
        'type',
        'movable_type',
        'movable_id',
        'quantity',
        'unit_cost',
        'total_cost',
        'user_id',
        'currency_id',
        'exchange_rate',
        'notes',
    ];

    protected $casts = [
        'quantity' => 'float',
        'unit_cost' => 'float',
        'total_cost' => 'float',
        'exchange_rate' => 'float',
    ];

    /**
     * Relation polymorphique : un mouvement concerne un produit ou un ingrédient
     */
    public function movable(): MorphTo
    {
        return $this->morphTo();
    }

    /**
     * Relation : utilisateur ayant créé le mouvement
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Relation : devise utilisée
     */
    public function currency(): BelongsTo
    {
        return $this->belongsTo(Currency::class);
    }

    /**
     * Accesseur pour obtenir le nom de l'objet concerné
     */
    public function getMovableNameAttribute(): string
    {
        if (!$this->movable) {
            return '-';
        }

        if ($this->movable instanceof \App\Models\Ingredient) {
            return $this->movable->name;
        }

        if ($this->movable instanceof \App\Models\Product) {
            return $this->movable->product_name;
        }

        return '-';
    }

    /**
     * Scope pour filtrer par type
     */
    public function scopeOfType($query, string $type)
    {
        return $query->where('type', $type);
    }

    /**
     * Scope pour filtrer par objet (produit/ingrédient)
     */
    public function scopeForMovable($query, string $movableType, int $movableId)
    {
        return $query->where('movable_type', $movableType)
                     ->where('movable_id', $movableId);
    }
}
