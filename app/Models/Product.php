<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    protected $fillable = [
        'product_name',
        'product_price',
        'product_category',
        'product_description',
        'product_photo',
        'product_photo2',   // <-- Add this
        'product_photo3',   // <-- Add this
    ];
}
