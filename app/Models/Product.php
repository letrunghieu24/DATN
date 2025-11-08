<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    protected $fillable = ['name','image', 'category_id', 'price', 'stock', 'status', 'brand', 'sku'];
    protected $casts = [
    'image' => 'array', // để lưu dưới dạng JSON
];

    public function category()
    {
        return $this->belongsTo(ProductCategory::class);
    }
}
