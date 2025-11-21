<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class StockMovement extends Model
{
    protected $fillable = ['product_id', 'type', 'quantity', 'user_id', 'note'];

    public function product()
    {
        return $this->belongsTo(Product::class);
    }

    protected static function booted()
    {
        static::created(function ($movement) {
            $product = $movement->product;
            if (!$product) return;
            if ($movement->type === 'in') {
                $product->increment('stock', $movement->quantity);
            } else {
                $product->decrement('stock', $movement->quantity);
            }
        });
    }
}
