<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Purchase extends Model
{
    use HasFactory;
    
    protected $fillable = [
        'product_id', 
        'supplier_id', 
        'currency_id', 
        'quantity', 
        'unit_cost', 
        'total_cost', 
        'due_date', 
        'type_purchase',
        'is_paid' // Ajouter cette ligne
    ];

    public function product()
    {
        return $this->belongsTo(Product::class);
    }

    public function supplier()
    {
        return $this->belongsTo(Supplier::class);
    }

    public function currency()
    {
        return $this->belongsTo(Currency::class);
    }

    public function notification()
    {
        return $this->belongsTo(Notifications::class);
    }
    
    public function purchaseReturns()
    {
        return $this->hasMany(PurchaseReturn::class);
    }

    // Méthode pour vérifier si l'achat est payé
    public function isPaid()
    {
        return $this->type_purchase == 1 ? true : ($this->is_paid == 1);
    }

    // Méthode pour marquer comme payé
    public function markAsPaid()
    {
        if ($this->type_purchase == 2) { // Seulement pour les crédits
            $this->update(['is_paid' => 1]);
            return true;
        }
        return false;
    }
}