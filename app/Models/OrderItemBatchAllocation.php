<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class OrderItemBatchAllocation extends Model
{
    protected $table = 'order_item_batch_allocations';
    protected $fillable = ['order_item_id', 'batch_item_id', 'quantity'];

    public function orderItem():BelongsTo
    {
        return $this->belongsTo(OrderItem::class);
    }

    public function batchItem():BelongsTo
    {
        return $this->belongsTo(BatchItem::class);
    }
    public function clientReturns(): HasMany
    {
        return $this->hasMany(ClientReturn::class, 'allocation_id');
    }
}
