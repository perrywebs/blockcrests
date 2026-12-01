<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\QueryException;

class Admin_wallets extends Model
{
    use HasFactory;

    protected $guarded = [];

    public const ADDRESS_FIELDS = [
        'btc' => 'Bitcoin (BTC)',
        'usdt' => 'Tether (USDT)',
        'cash_app' => 'Cash App',
        'paypal' => 'PayPal',
        'zelle' => 'Zelle',
        'bnb' => 'BNB Smart Chain (BEP20)',
        'bch' => 'Bitcoin Cash (BCH)',
        'ltc' => 'Litecoin (LTC)',
        'xrp' => 'XRP',
    ];

    /**
     * The legacy subscription-wallet table is a singleton configuration row.
     * Create an empty row on first use so both admin and user pages can render
     * safely before any wallet address has been supplied.
     */
    public static function configuration(): self
    {
        if ($wallet = static::query()->orderBy('id')->first()) {
            return $wallet;
        }

        try {
            return static::query()->create(['id' => 1] + array_fill_keys(array_keys(self::ADDRESS_FIELDS), ''));
        } catch (QueryException $exception) {
            // Handle two first-time requests attempting to create the singleton.
            if ($wallet = static::query()->orderBy('id')->first()) {
                return $wallet;
            }

            throw $exception;
        }
    }

    public static function addressConfigured(?string $value): bool
    {
        $value = trim((string) $value);

        return $value !== '' && mb_strtolower($value) !== 'wallet not available';
    }

    public function user(): BelongsTo {
        return $this->belongsTo(User::class);
    }
}
