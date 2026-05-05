<?php
// database/migrations/xxxx_xx_xx_000002_create_orders_table.php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('orders', function (Blueprint $table) {
            $table->id();
            $table->string('customer_name')->nullable();
            $table->string('customer_phone');
            $table->text('address');
            $table->text('instructions')->nullable();
            $table->string('payment_method'); // 'on_delivery' or 'transfer'
            $table->decimal('subtotal', 10, 0);
            $table->decimal('packaging_fee', 10, 0)->default(300);
            $table->decimal('delivery_fee', 10, 0)->default(1000);
            $table->decimal('total', 10, 0);
            $table->text('cart_snapshot'); // JSON of cart items
            $table->string('status')->default('pending');
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('orders');
    }
};
