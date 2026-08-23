<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    use HasFactory;

    protected $fillable = [
        'customer_name',
        'customer_phone',
        'address',
        'delivery_zone',
        'instructions',
        'payment_method',
        'subtotal',
        'packaging_fee',
        'packaging_per_unit',
        'delivery_fee',
        'total',
        'cart_snapshot',
        'status'
    ];

    protected $casts = [
        'cart_snapshot' => 'array',
    ];

    public function items()
    {
        return $this->hasMany(OrderItem::class);
    }
}