<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
    use HasFactory;

    protected $table = 'categories';
    protected $primaryKey = 'idcategory';
    protected $fillable = ['name', 'description', 'companies_idcompany'];

    public function company()
    {
        return $this->belongsTo(Company::class, 'companies_idcompany');
    }

    public function products()
    {
        return $this->hasMany(Product::class, 'categories_idcategory');
    }

    public function services()
    {
        return $this->hasMany(Service::class, 'categories_idcategory');
    }
}
