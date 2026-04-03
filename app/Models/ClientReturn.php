<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ClientReturn extends Model
{
    protected $fillable = ['order_item_id', 'allocation_id', 'quantity', 'returned_at'];

    protected $casts = [
        'returned_at' => 'datetime',
    ];

    public function orderItem():BelongsTo
    {
        return $this->belongsTo(OrderItem::class);
    }

    public function allocation():BelongsTo
    {
        return $this->belongsTo(OrderItemBatchAllocation::class, 'allocation_id');
    }



    public function clientReturns(): HasMany
    {
        return $this->hasMany(ClientReturn::class, 'allocation_id');
    }
}
