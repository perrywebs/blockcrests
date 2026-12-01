<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('bonus_settings', function (Blueprint $table) {
            $table->id();
            $table->string('kind')->unique();
            $table->boolean('enabled')->default(false);
            $table->decimal('amount', 15, 2)->default(0);
            $table->string('destination')->default('total_balance');
            $table->timestamps();
        });

        Schema::create('bonus_awards', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('referred_user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('awarded_by')->nullable()->constrained('users')->nullOnDelete();
            $table->string('kind');
            $table->decimal('amount', 15, 2);
            $table->string('destination');
            $table->string('description')->nullable();
            $table->string('idempotency_key')->unique();
            $table->timestamps();
            $table->unique(['kind', 'referred_user_id']);
            $table->index(['user_id', 'kind']);
        });

        Schema::create('investment_plans', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->text('description');
            $table->decimal('minimum_amount', 15, 2);
            $table->decimal('maximum_amount', 15, 2);
            $table->decimal('roi_percentage', 8, 4);
            $table->unsignedInteger('duration');
            $table->string('duration_unit', 10);
            $table->boolean('enabled')->default(true);
            $table->timestamps();
            $table->index(['enabled', 'name']);
        });

        Schema::create('investments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('investment_plan_id')->nullable()->constrained('investment_plans')->nullOnDelete();
            $table->string('plan_name');
            $table->decimal('principal_amount', 15, 2);
            $table->decimal('roi_percentage', 8, 4);
            $table->decimal('expected_profit', 15, 2);
            $table->string('purchased_from')->default('balance');
            $table->dateTime('matures_at');
            $table->string('status')->default('active');
            $table->decimal('actual_profit', 15, 2)->nullable();
            $table->decimal('principal_returned_amount', 15, 2)->default(0);
            $table->boolean('principal_returned')->default(false);
            $table->foreignId('completed_by')->nullable()->constrained('users')->nullOnDelete();
            $table->dateTime('completed_at')->nullable();
            $table->timestamps();
            $table->index(['status', 'matures_at']);
            $table->index(['user_id', 'status']);
        });

        Schema::create('payment_methods', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('ticker', 20)->nullable()->unique();
            $table->longText('instructions')->nullable();
            $table->longText('wallet_address')->nullable();
            $table->string('image_url', 2048)->nullable();
            $table->string('visibility')->default('deposit');
            $table->boolean('enabled')->default(false);
            $table->timestamps();
            $table->index(['enabled', 'visibility']);
        });

        foreach ([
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
        ] as $method) {
            \Illuminate\Support\Facades\DB::table('payment_methods')->insert($method + [
                'instructions' => null,
                'wallet_address' => null,
                'visibility' => 'deposit',
                'enabled' => false,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }

        Schema::table('users', function (Blueprint $table) {
            $table->decimal('balance', 15, 2)->default(0)->change();
            $table->decimal('earnings_balance', 15, 2)->default(0)->change();
            $table->decimal('sub_balance', 15, 2)->default(0)->change();
            $table->string('referral_code', 20)->nullable()->unique();
            $table->foreignId('referred_by')->nullable()->after('referral_code')
                ->constrained('users')->nullOnDelete();
        });

        Schema::table('transactions', function (Blueprint $table) {
            $table->string('idempotency_key')->nullable()->unique();
            $table->string('transaction_reference')->nullable();
            $table->string('transaction_method', 20)->nullable();
            $table->string('transaction_balance_source', 30)->nullable();
            $table->text('transaction_description')->nullable();
            $table->foreignId('payment_method_id')->nullable()
                ->constrained('payment_methods')->nullOnDelete();
            $table->index(['transaction_category', 'transaction_status']);
        });

        foreach (['welcome', 'normal', 'referral'] as $kind) {
            \Illuminate\Support\Facades\DB::table('bonus_settings')->insert([
                'kind' => $kind,
                'enabled' => false,
                'amount' => 0,
                'destination' => 'total_balance',
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }

    public function down(): void
    {
        Schema::table('transactions', function (Blueprint $table) {
            $table->dropForeign(['payment_method_id']);
            $table->dropIndex(['transaction_category', 'transaction_status']);
            $table->dropUnique(['idempotency_key']);
            $table->dropColumn([
                'idempotency_key',
                'transaction_reference',
                'transaction_method',
                'transaction_balance_source',
                'transaction_description',
                'payment_method_id',
            ]);
        });

        Schema::table('users', function (Blueprint $table) {
            $table->dropForeign(['referred_by']);
            $table->dropUnique(['referral_code']);
            $table->dropColumn(['referral_code', 'referred_by']);
        });

        Schema::dropIfExists('payment_methods');
        Schema::dropIfExists('investments');
        Schema::dropIfExists('investment_plans');
        Schema::dropIfExists('bonus_awards');
        Schema::dropIfExists('bonus_settings');
    }
};
