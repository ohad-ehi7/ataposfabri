<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SaleItems extends Model
{
    use HasFactory;

    protected $fillable = [
        'sale_id',
        'product_id',
        'quantity',
        'unit_price',
        'converted_price',
        'rate_sale_used',
        'service_id',
        'rate_buying_used',
        'profit'
    ];

    public function sale()
    {
        return $this->belongsTo(Sale::class);
    }

    // a sale items belongs to one product
    public function product()
    {
        return $this->belongsTo(Product::class);
    }

    public function service()
    {
        return $this->belongsTo(Service::class);
    }
}
