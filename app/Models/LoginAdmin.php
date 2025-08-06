<?php

namespace App\Models;
use Laravel\Sanctum\HasApiTokens;

use Illuminate\Foundation\Auth\User as Authenticatable;

class LoginAdmin extends Authenticatable
{
    use HasApiTokens;

    protected $table = 'login_admins';
    
    protected $fillable = ['email', 'password'];

    protected $hidden = ['password'];
}
