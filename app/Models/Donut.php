<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Donut extends Model
{
    protected $fillable = ['name', 'description', 'price', 'image', 'stock', 'category_id', 'is_available'];

    public function category()
    {
        return $this->belongsTo(Category::class);
    }
}