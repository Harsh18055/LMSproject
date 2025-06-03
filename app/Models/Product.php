<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

use Illuminate\Database\Eloquent\Factories\HasFactory;

class Product extends Model
{
    use HasFactory;

    protected $fillable = [
        'product_name',
        'product_photo',
        'price',
        'sale_price',
        'description',
        'qty',
        'tax',
        'total',
    ];
}
