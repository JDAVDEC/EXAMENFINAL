<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Service extends Model
{
    use HasFactory;

    protected $table = 'services';
    protected $primaryKey = 'idservice';
    protected $fillable = [
        'name', 'description', 'price', 
        'categories_idcategory', 'companies_idcompany'
    ];

    public function category()
    {
        return $this->belongsTo(Category::class, 'categories_idcategory');
    }

    public function company()
    {
        return $this->belongsTo(Company::class, 'companies_idcompany');
    }

    public function carts()
    {
        return $this->hasMany(Cart::class, 'services_idservice');
    }

    public function orders()
    {
        return $this->hasMany(Order::class, 'services_idservice');
    }
}
