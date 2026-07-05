<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class FlashSale extends Model
{
    protected $casts = [
        'start_time' => 'datetime',
        'end_time' => 'datetime',
    ];
    protected $fillable = [
        'product_id',
        'discount_price',
        'discount_percentage',
        'start_time',
        'end_time',
        'is_active'
    ];

    public function product()
    {
        return $this->belongsTo(Product::class);
    }

    // Scope untuk flash sale aktif
    public function scopeActive($query)
    {
        return $query->where('is_active', 1)
            ->where('start_time', '<=', now())
            ->where('end_time', '>=', now());
    }
}