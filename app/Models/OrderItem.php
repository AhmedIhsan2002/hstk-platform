<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class OrderItem extends Model
{
      protected $fillable = [
        'order_id',
        'itemable_id',
        'itemable_type',
        'item_type',
        'quantity',
        'price',
        'details',
    ];

    public function order()
    {
        return $this->belongsTo(Order::class);
    }

    public function itemable()
    {
        return $this->morphTo();
    }
}
