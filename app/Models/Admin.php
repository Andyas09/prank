<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use App\Traits\Auditable;

class Admin extends Authenticatable
{
    use Auditable;
    protected $fillable = ['username', 'password'];

    protected $hidden = ['password'];
}


