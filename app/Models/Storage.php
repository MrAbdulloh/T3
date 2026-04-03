<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Storage extends Model
{
    protected $fillable = ['name'];

    public function batchItems(): HasMany
    {
        return $this->hasMany(BatchItem::class);
    }
}
