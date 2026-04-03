<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class OrderItem extends Model
{
    protected $fillable = [
        'order_id',
        'product_id',
        'quantity',
        'sale_price',
    ];

    public function order():BelongsTo
    {
        return $this->belongsTo(Order::class);
    }
    public function product():BelongsTo
    {
        return $this->belongsTo(Product::class);
    }
    public function allocations():HasMany
    {
           return $this->hasMany(OrderItemBatchAllocation::class);
    }

    public function returns(): HasMany
    {
        return $this->hasMany(ClientReturn::class);
    }

}
