<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class OrderItem extends Model
{
    protected $fillable = [
        'order_id',
        'burger_id',
        'burger_name',
        'quantity',
        'price',
        'subtotal'
    ];

    public function burger()
    {
        return $this->belongsTo(Burger::class);
    }
}