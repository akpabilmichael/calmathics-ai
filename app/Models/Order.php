<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    protected $fillable = [
        'order_number',
        'customer_name',
        'customer_phone',
        'customer_email',
        'country',
        'delivery_address',
        'product',
        'quantity',
        'amount',
        'payment_status',
        'order_status',
    ];
}