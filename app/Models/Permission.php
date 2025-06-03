<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Permission extends Model
{
    use HasFactory;
    
    protected $fillable = [
        'role_id', 'module', 'can_view', 'can_create', 'can_edit', 'can_delete'
    ];
}
