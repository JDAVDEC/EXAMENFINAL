<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;

class User extends Authenticatable
{
    use HasFactory;

    protected $table = 'users';
    protected $primaryKey = 'iduser';
    protected $fillable = ['name', 'lastname', 'email', 'username', 'password'];

    public function roles()
    {
        return $this->belongsToMany(Role::class, 'roles_users', 'users_iduser', 'roles_idrole');
    }

    public function companies()
    {
        return $this->hasMany(Company::class, 'users_iduser');
    }

    public function carts()
    {
        return $this->hasMany(Cart::class, 'users_iduser');
    }

    public function deliveries()
    {
        return $this->hasMany(Delivery::class, 'users_iduser');
    }

    public function vehicles()
    {
        return $this->hasMany(Vehicle::class, 'users_iduser');
    }

    public function orders()
    {
        return $this->hasMany(Order::class, 'users_iduser');
    }
}


