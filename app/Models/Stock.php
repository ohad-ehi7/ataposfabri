<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Product;

class Stock extends Model
{
    protected $fillable = ['product_id', 'old_quantity', 'new_quantity', 'price', 'alert_threshold'];
    use HasFactory;

    public function product(){
        return $this->belongsTo(Product::class);
    }
}
