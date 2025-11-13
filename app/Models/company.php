<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Company extends Model
{
    use HasFactory;

    protected $table = 'companies';
    protected $primaryKey = 'idcompany';
    protected $fillable = [
        'company_name', 'legal_representative_name', 'ruc', 'users_iduser'
    ];

    public function user()
    {
        return $this->belongsTo(User::class, 'users_iduser');
    }

    public function categories()
    {
        return $this->hasMany(Category::class, 'companies_idcompany');
    }

    public function products()
    {
        return $this->hasMany(Product::class, 'companies_idcompany');
    }

    public function services()
    {
        return $this->hasMany(Service::class, 'companies_idcompany');
    }

    public function orders()
    {
        return $this->hasMany(Order::class, 'companies_idcompany');
    }
}
