<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class BillProduct extends Model
{
    use HasFactory;

    // Define the table name if different from the default
    protected $table = 'bill_products';

    // Define the fillable fields
    protected $fillable = [
        'bill_id',
        'product_name',
        'price',
        'qty',
        'tax',
        'total',
        'product_photo',
    ];

    // Relationship with Bill (Inverse One-to-Many)
    public function bill()
    {
        return $this->belongsTo(Bill::class);
    }
}
