<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class Product extends Model
{
    protected $fillable = [
        'id_distributor',  
        'name',
        'price',
        'category',
        'description',
        'image'
    ];
    public function distributor()
    {
        return $this->belongsTo(Distributor::class, 'id_distributor');
    }
}