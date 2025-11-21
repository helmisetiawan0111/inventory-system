<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    protected $fillable = ['sku', 'name', 'description', 'stock', 'price'];

    public function stockMovements()
    {
        return $this->hasMany(StockMovement::class);
    }
}
