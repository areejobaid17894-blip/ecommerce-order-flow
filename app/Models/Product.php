<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    protected $fillable = ['name', 'price', 'stock_quantity'];

    public function orderItems()
    {
        return $this->hasMany(OrderItem::class);
    }

    public function hasEnoughStock(int $quantity): bool
    {
        return $this->stock_quantity >= $quantity;
    }

    public function reduceStock(int $quantity): void
    {
        $this->decrement('stock_quantity', $quantity, []);
    }

    public function restoreStock(int $quantity): void
    {
        $this->increment('stock_quantity', $quantity, []);
    }
}

