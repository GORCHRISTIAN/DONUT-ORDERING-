<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class OrderItem extends Model
{
    protected $fillable = ['order_id', 'donut_id', 'quantity', 'price'];

    public function donut()
    {
        return $this->belongsTo(Donut::class);
    }

    public function order()
    {
        return $this->belongsTo(Order::class);
    }
}