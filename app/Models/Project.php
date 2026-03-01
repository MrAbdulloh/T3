<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Support\Str;

class Project extends Model
{
    use HasFactory;
    protected $fillable = [
        'name',
        'description',
        'sms_provider',
        'is_active',
        'api_key',
    ];


    protected $casts = [
        'is_active' => 'boolean',
    ];

    protected static function booted()
    {
        static::creating(function ($project) {
            $project->api_key = Str::uuid();
        });
    }

    public function scopeActive(Builder $query)
    {
        return $query->where('is_active', true);
    }

    public function smsMessages(): HasMany
    {
        return $this->hasMany(SmsMessage::class);
    }

    public function scopeByApiKey(Builder $query, $api_key): Builder
    {
        return $query->where('api_key', $api_key);
    }
}
