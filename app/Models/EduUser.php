<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class EduUser extends Model
{
    use HasFactory;
    use SoftDeletes; 

    protected $table = 'edu_users';

    protected $fillable = [
        'username',
        'email',
        'password',
        'confirm_password',
    ];
}
