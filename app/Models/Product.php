<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Product extends Model
{
    protected $fillable = [
        'sub_category_id',
        'name',
        'slug',
        'description',
        'price',
        'image',
        'is_featured',
        'is_best_selling'
    ];

    public function subCategory()
    {
        return $this->belongsTo(SubCategory::class);
    }

    protected static function boot()
    {
        parent::boot();
        static::creating(function ($product) {
            $product->slug = Str::slug($product->name);
        });
    }
}
