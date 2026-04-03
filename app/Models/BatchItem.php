<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class BatchItem extends Model
{
    protected $fillable = [
        'batch_id',
        'product_id',
        'storage_id',
        'initial_quantity',
        'remaining_quantity',
        'purchase_price'
    ];

    protected $casts = [
        'initial_quantity' => 'decimal:3',
        'remaining_quantity' => 'decimal:3',
        'purchase_price' => 'decimal:2',
    ];

    public function batch(): BelongsTo
    {
        return $this->belongsTo(Batch::class);
    }

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }

    public function storage(): BelongsTo
    {
        return $this->belongsTo(Storage::class);
    }

    public function allocations(): HasMany
    {
        return $this->hasMany(OrderItemBatchAllocation::class);
    }

    public function providerReturns(): HasMany
    {
        return $this->hasMany(ProviderReturn::class);
    }
}
