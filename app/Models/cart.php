<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Cart extends Model
{
    use HasFactory;

    protected $table = 'carts';
    protected $primaryKey = 'idcart';
    protected $fillable = [
        'quantity', 'users_iduser', 'products_idproduct', 'services_idservice'
    ];

    public function user()
    {
        return $this->belongsTo(User::class, 'users_iduser');
    }

    public function product()
    {
        return $this->belongsTo(Product::class, 'products_idproduct');
    }

    public function service()
    {
        return $this->belongsTo(Service::class, 'services_idservice');
    }
}
