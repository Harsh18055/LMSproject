<?php

namespace App\Models;

use App\Models\EduAdmin;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Role extends Model
{
    use HasFactory;
    use SoftDeletes; 

    protected $fillable = ['name'];

    public function eduAdmins()
{
    return $this->hasMany(EduAdmin::class);
}

}
