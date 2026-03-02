<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PurchaseReturn extends Model
{
    use HasFactory;

    protected $fillable = [
        'purchasereturn_code',
        'purchase_id',
        'product_id',
        'supplier_id',
        'quantity',
        'unit_cost',
        'total_cost',
        'return_date',
        'reason',
        'status',
        'payment_method' // Retiré payment_status car absent du schéma
    ];

    // Relations
    public function purchase()
    {
        return $this->belongsTo(Purchase::class);
    }

    public function product()
    {
        return $this->belongsTo(Product::class);
    }

    public function supplier()
    {
        return $this->belongsTo(Supplier::class);
    }

    // Constantes pour les statuts (version enum)
    const STATUS_PENDING = 'pending';
    const STATUS_APPROVED = 'approved';
    const STATUS_REJECTED = 'rejected';

    // Constantes pour les méthodes de paiement
    const PAYMENT_CASH = 'cash';
    const PAYMENT_CREDIT = 'credit';

    // Méthode pour générer le code de retour
    public static function generateReturnCode()
    {
        $prefix = 'PURRET-';
        $date = now()->format('Ymd');
        $lastReturn = self::where('purchasereturn_code', 'like', $prefix.$date.'%')->latest()->first();
        
        $number = $lastReturn ? (int)substr($lastReturn->purchasereturn_code, -4) + 1 : 1;
        
        return $prefix.$date.str_pad($number, 4, '0', STR_PAD_LEFT);
    }
}