<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    protected $fillable = [
        'id_distributor',  // ← Tambahkan ini
        'name',
        'price',
        'category',
        'description',
        'image'
    ];

    // Relasi ke Distributor
    public function distributor()
    {
        return $this->belongsTo(Distributor::class, 'id_distributor');
    }
}