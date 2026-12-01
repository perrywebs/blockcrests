<?php

namespace Database\Seeders;

use App\Models\PaymentMethod;
use Illuminate\Database\Seeder;

class PaymentMethodSeeder extends Seeder
{
    public function run(): void
    {
        $methods = [
            [
                'name' => 'Bitcoin',
                'ticker' => 'BTC',
                'image_url' => 'https://assets.coingecko.com/coins/images/1/large/bitcoin.png',
            ],
            [
                'name' => 'Tether',
                'ticker' => 'USDT',
                'image_url' => 'https://assets.coingecko.com/coins/images/325/large/Tether.png',
            ],
            [
                'name' => 'XRP',
                'ticker' => 'XRP',
                'image_url' => 'https://assets.coingecko.com/coins/images/44/large/xrp-symbol-white-128.png',
            ],
        ];

        foreach ($methods as $method) {
            PaymentMethod::firstOrCreate(
                ['ticker' => $method['ticker']],
                $method + [
                    'instructions' => null,
                    'wallet_address' => null,
                    'visibility' => 'deposit',
                    'enabled' => false,
                ]
            );
        }
    }
}
