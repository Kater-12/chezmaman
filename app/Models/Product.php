<?php
// app/Models/Product.php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    use HasFactory;

    protected $fillable = [
        'name', 'description', 'price', 'is_custom_price', 
        'category', 'image_url', 'is_available'
    ];

    protected $casts = [
        'price' => 'decimal:0',
        'is_custom_price' => 'boolean',
        'is_available' => 'boolean'
    ];
}