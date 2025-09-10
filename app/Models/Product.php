<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    protected $fillable =
    [
        'name',
        'SKU',
        'price',
        'category_id',
        'supplier_id',
    ];
}
