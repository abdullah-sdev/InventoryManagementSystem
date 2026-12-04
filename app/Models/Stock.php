<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

#[Fillable([
    'product_id',
    'quantity',
    'minimum_quantity',
])]
class Stock extends Model
{
    public function product()
    {
        return $this->belongsTo(Product::class);
    }
}
