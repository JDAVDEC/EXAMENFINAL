<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Delivery extends Model
{
    use HasFactory;

    protected $table = 'deliveries';
    protected $primaryKey = 'iddelivery';
    protected $fillable = [
        'driver_name', 'vehicle_plate', 'orders_idorder', 'users_iduser'
    ];

    public function order()
    {
        return $this->belongsTo(Order::class, 'orders_idorder');
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'users_iduser');
    }
}
