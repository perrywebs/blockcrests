<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Investment extends Model
{
    protected $fillable = [
        'user_id',
        'investment_plan_id',
        'plan_name',
        'principal_amount',
        'roi_percentage',
        'expected_profit',
        'purchased_from',
        'matures_at',
        'status',
        'actual_profit',
        'principal_returned_amount',
        'principal_returned',
        'completed_by',
        'completed_at',
    ];

    protected $casts = [
        'principal_amount' => 'decimal:2',
        'roi_percentage' => 'decimal:4',
        'expected_profit' => 'decimal:2',
        'actual_profit' => 'decimal:2',
        'principal_returned_amount' => 'decimal:2',
        'principal_returned' => 'boolean',
        'matures_at' => 'datetime',
        'completed_at' => 'datetime',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function plan(): BelongsTo
    {
        return $this->belongsTo(InvestmentPlan::class, 'investment_plan_id');
    }

    public function completedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'completed_by');
    }
}
