<?php

namespace App\Models;


use App\Models\Stock;
use App\Models\Currency;
use App\Models\SaleItems;
use App\Models\Purchase;
use App\Models\SubCategory;
use App\Models\Notifications;
use App\Models\PurchaseReturn;
use App\Models\Recipe;
use App\Models\StockMovement;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\MorphMany;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Product extends Model
{
	use HasFactory;
	protected $casts = [
    'avrg_cost' => 'float',
    'price'     => 'float',
    'tax'       => 'float',
    'profit_margin' => 'float',
];

	protected $fillable = [
        'barcode', 
        'product_name', 
        'product_description', 
        'price', 
        'quantity', 
        'subcategory_id', 
        'avrg_cost', 
        'tax', 
        'profit_margin', 
        'alert_threshold', 
        'date_expiration', 
        'currency_id',
        'product_type', // 'simple' ou 'manufactured'
    ];

	/**
	 * Vérifie si le produit est de type simple (vendu tel quel)
	 */
	public function isSimple(): bool
	{
		return $this->product_type === 'simple';
	}

	/**
	 * Vérifie si le produit est de type manufactured (fraîchement préparé)
	 */
	public function isManufactured(): bool
	{
		return $this->product_type === 'manufactured';
	}

	public function subcategory()
	{
		return $this->belongsTo(SubCategory::class);
	}

	public function currency()
	{
		return $this->belongsTo(Currency::class);
	}

	public function stock()
	{
		return $this->hasMany(Stock::class);
	}

	// A product can belong to many sale items
	public function saleItem()
	{
		return $this->hasMany(SaleItems::class);
	}

	public function purchases()
	{
		return $this->hasMany(Purchase::class);
	}

	public function notification()
	{
		return $this->belongsTo(Notifications::class);
	}

	public function notifications()
	{
		return $this->morphMany(Notifications::class, 'notifiable');
	}
	public function purchaseReturns()
	{
		return $this->hasMany(PurchaseReturn::class);
	}

	/**
	 * Relation : un produit manufactured peut avoir une recette
	 */
	public function recipes(): HasMany
	{
		return $this->hasMany(Recipe::class);
	}

	/**
	 * Relation : un produit peut avoir des mouvements de stock
	 */
	public function stockMovements(): MorphMany
	{
		return $this->morphMany(StockMovement::class, 'movable');
	}

	/**
	 * Calcule le coût de revient du produit manufactured
	 * en sommant les coûts des ingrédients
	 * 
	 * @param float $exchangeRate Taux de change vers la devise de référence
	 * @return float Coût de revient total
	 */
	public function calculateManufacturingCost(float $exchangeRate = 1): float
	{
		if (!$this->isManufactured()) {
			return $this->avrg_cost;
		}

		$totalCost = 0;
		
		foreach ($this->recipes as $recipe) {
			$ingredientCost = $recipe->ingredient->cost_per_unit * $recipe->quantity;
			$totalCost += $ingredientCost * $exchangeRate;
		}
		
		return $totalCost;
	}

	/**
	 * Met à jour automatiquement le coût de revient
	 * après une modification de recette ou d'achat d'ingrédient
	 */
	public function updateAverageCost(): void
	{
		if ($this->isManufactured()) {
			$this->avrg_cost = $this->calculateManufacturingCost();
			$this->save();
		}
	}

	/**
	 * Vérifie si les ingrédients nécessaires sont disponibles en stock
	 * pour vendre une quantité donnée du produit
	 * 
	 * @param float $quantity Quantité à vendre
	 * @return bool True si le stock est suffisant
	 */
	public function hasEnoughIngredients(float $quantity = 1): bool
	{
		if ($this->isSimple()) {
			return $this->quantity >= $quantity;
		}

		foreach ($this->recipes as $recipe) {
			$requiredQuantity = $recipe->quantity * $quantity;
			$availableQuantity = $recipe->ingredient->stock_quantity;
			
			if ($requiredQuantity > $availableQuantity) {
				return false;
			}
		}
		
		return true;
	}

	/**
	 * Déduit les ingrédients du stock lors d'une vente
	 * 
	 * @param float $quantity Quantité de produit vendu
	 * @param int $userId ID de l'utilisateur effectuant la vente
	 * @param int $currencyId ID de la devise utilisée
	 * @param float $exchangeRate Taux de change utilisé
	 * @return float Coût total des ingrédients déduits
	 */
	public function deductIngredientsFromStock(float $quantity, int $userId, int $currencyId, float $exchangeRate = 1): float
	{
		if ($this->isSimple()) {
			return 0;
		}

		$totalCost = 0;

		foreach ($this->recipes as $recipe) {
			$deductedQuantity = $recipe->quantity * $quantity;
			$ingredient = $recipe->ingredient;
			
			// Calcul du coût
			$cost = $deductedQuantity * $ingredient->cost_per_unit;
			$totalCost += $cost * $exchangeRate;

			// Mise à jour du stock de l'ingrédient
			$ingredient->stock_quantity -= $deductedQuantity;
			$ingredient->save();

			// Enregistrer le mouvement de stock
			StockMovement::create([
				'type' => 'sale',
				'movable_type' => 'ingredient',
				'movable_id' => $ingredient->id,
				'quantity' => $deductedQuantity,
				'unit_cost' => $ingredient->cost_per_unit,
				'total_cost' => $cost,
				'user_id' => $userId,
				'currency_id' => $currencyId,
				'exchange_rate' => $exchangeRate,
				'notes' => "Vente du produit: {$this->product_name} (qty: {$quantity})",
			]);
		}

		return $totalCost;
	}
}
