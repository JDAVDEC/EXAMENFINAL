<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Vehicle extends Model
{
    use HasFactory;

    protected $table = 'vehicles';
    protected $primaryKey = 'idvehicle';
    protected $fillable = ['brand', 'model', 'plate', 'users_iduser'];

    public function user()
    {
        return $this->belongsTo(User::class, 'users_iduser');
    }
}
