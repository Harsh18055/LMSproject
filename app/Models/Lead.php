<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Lead extends Model
{
    use HasFactory;
    use SoftDeletes; 

    protected $fillable = [
        'email',
        'business_name',
        'owner_name',
        'phone',
        'status',
    ];

    public function bills()
{
    return $this->hasMany(Bill::class);
}
}
