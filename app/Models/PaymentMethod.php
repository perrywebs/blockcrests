<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class PaymentMethod extends Model
{
    protected $fillable = [
        'name',
        'ticker',
        'instructions',
        'wallet_address',
        'image_url',
        'visibility',
        'enabled',
    ];

    protected $casts = ['enabled' => 'boolean'];

    public function scopeVisibleFor(Builder $query, string $purpose): Builder
    {
        return $query->where('enabled', true)
            ->whereIn('visibility', [$purpose, 'both']);
    }

    public function transactions(): HasMany
    {
        return $this->hasMany(Transactions::class);
    }
}
