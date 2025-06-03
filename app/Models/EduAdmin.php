<?php

namespace App\Models;

use App\Models\Role;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class EduAdmin extends Model
{
    use HasFactory;
    use SoftDeletes;

    protected $fillable = ['email', 'password','role_id','name', 'photo'];

    public function role()
{
    return $this->belongsTo(Role::class);
}

}
