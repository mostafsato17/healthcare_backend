<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    use HasFactory;
    protected $fillable = [
        'product_name',
        'product_photo',
        'product_desc',
        'product_quantity',
        'product_price',
        'product_rating',
        'product_ml_or_pcs'
    ];
    public function cart()
    {
        return $this->hasMany(Cart::class);
    }
}
