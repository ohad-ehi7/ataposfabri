<?php

namespace App\Models;

use App\Models\Product;
use App\Models\Category;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class SubCategory extends Model
{
    use HasFactory;
    protected $fillable = [
    'sub_category_code',
    'category_id',
    'name',
    'description',
];


    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function product()
	{
		return $this->hasMany(Product::class, 'subcategory_id');
	}
}
