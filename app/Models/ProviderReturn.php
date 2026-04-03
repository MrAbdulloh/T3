<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ProviderReturn extends Model
{
    protected $fillable = ['batch_item_id', 'quantity', 'reason', 'returned_at'];
    protected $casts = [
        'returned_at' => 'datetime',
    ];
    public function batchItem(): BelongsTo
    {
        return $this->belongsTo(BatchItem::class);
    }
}
