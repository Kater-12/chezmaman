<?php
// app/Models/Order.php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    use HasFactory;

    protected $fillable = [
        'customer_name', 'customer_phone', 'address', 'instructions',
        'payment_method', 'subtotal', 'packaging_fee', 'delivery_fee',
        'total', 'cart_snapshot', 'status'
    ];

    protected $casts = [
        'cart_snapshot' => 'array',
    ];
}