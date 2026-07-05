<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Distributor extends Model
{
    protected $fillable = [
        'name',
        'address',
        'phone',
        'email'
    ];

    // Relasi ke Product
    public function products()
    {
        return $this->hasMany(Product::class, 'id_distributor');
    }
}