<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class InvestmentPlan extends Model
{
    protected $fillable = [
        'name',
        'description',
        'minimum_amount',
        'maximum_amount',
        'roi_percentage',
        'duration',
        'duration_unit',
        'enabled',
    ];

    protected $casts = [
        'minimum_amount' => 'decimal:2',
        'maximum_amount' => 'decimal:2',
        'roi_percentage' => 'decimal:4',
        'enabled' => 'boolean',
    ];

    public function investments(): HasMany
    {
        return $this->hasMany(Investment::class);
    }
}
