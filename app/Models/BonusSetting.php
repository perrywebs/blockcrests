<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BonusSetting extends Model
{
    protected $fillable = ['kind', 'enabled', 'amount', 'destination'];

    protected $casts = [
        'enabled' => 'boolean',
        'amount' => 'decimal:2',
    ];
}
