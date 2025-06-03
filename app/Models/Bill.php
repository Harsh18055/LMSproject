<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Bill extends Model
{
    use HasFactory;

    // Define the table name if different from the default
    protected $table = 'bills';

    // Define the fillable fields
    protected $fillable = [
        'owner_name',
        'email',
        'business_name',
        'phone',
        'grand_total',
        'lead_id',
    ];

    public function billProducts()
    {
        return $this->hasMany(BillProduct::class);
    }
    
    public function lead()
{
    return $this->belongsTo(Lead::class);
}

}

