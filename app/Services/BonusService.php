<?php

namespace App\Services;

use App\Mail\AppMail;
use App\Models\BonusAward;
use App\Models\BonusSetting;
use App\Models\Notifications;
use App\Models\Transactions;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;

class BonusService
{
    public function awardConfigured(string $kind, User $recipient, ?User $referredUser = null): ?BonusAward
    {
        if ($kind === 'referral' && !$referredUser) {
            return null;
        }

        return DB::transaction(function () use ($kind, $recipient, $referredUser) {
            $idempotencyKey = $kind === 'referral'
                ? 'bonus:referral:' . $referredUser?->id
                : 'bonus:' . $kind . ':' . $recipient->id;

            if ($existing = BonusAward::where('idempotency_key', $idempotencyKey)->first()) {
                return $existing;
            }

            $setting = BonusSetting::where('kind', $kind)->lockForUpdate()->first();
            if (!$setting || !$setting->enabled || (float) $setting->amount <= 0) {
                return null;
            }

            if ($existing = BonusAward::where('idempotency_key', $idempotencyKey)->first()) {
                return $existing;
            }

            $user = User::whereKey($recipient->id)->lockForUpdate()->firstOrFail();
            $column = $this->balanceColumn($setting->destination);
            $amount = number_format((float) $setting->amount, 2, '.', '');

            $award = BonusAward::create([
                'user_id' => $user->id,
                'referred_user_id' => $referredUser?->id,
                'kind' => $kind,
                'amount' => $amount,
                'destination' => $setting->destination,
                'description' => ucfirst($kind) . ' bonus',
                'idempotency_key' => $idempotencyKey,
            ]);

            $user->increment($column, $amount);
            $this->recordTransaction($user, $amount, $kind . ' bonus', $idempotencyKey, ucfirst($kind) . ' bonus');

            return $award;
        });
    }

    public function awardManual(
        User $recipient,
        float $amount,
        string $destination,
        ?string $description,
        User $admin
    ): BonusAward {
        return DB::transaction(function () use ($recipient, $amount, $destination, $description, $admin) {
            $setting = BonusSetting::where('kind', 'normal')->lockForUpdate()->first();
            if (!$setting || !$setting->enabled) {
                throw new \RuntimeException('Normal bonuses are currently disabled.');
            }

            $user = User::whereKey($recipient->id)->lockForUpdate()->firstOrFail();
            $amount = number_format($amount, 2, '.', '');
            $key = 'bonus:normal:' . Str::uuid();
            $reason = $description ?: 'Admin-awarded normal bonus';

            $award = BonusAward::create([
                'user_id' => $user->id,
                'awarded_by' => $admin->id,
                'kind' => 'normal',
                'amount' => $amount,
                'destination' => $destination,
                'description' => $reason,
                'idempotency_key' => $key,
            ]);

            $user->increment($this->balanceColumn($destination), $amount);
            $this->recordTransaction($user, $amount, 'normal bonus', $key, $reason);

            return $award;
        });
    }

    private function recordTransaction(User $user, string $amount, string $label, string $key, string $description): void
    {
        Transactions::create([
            'user_id' => $user->id,
            'transaction_id' => Str::uuid()->toString(),
            'idempotency_key' => $key,
            'transaction_date' => now()->toDateString(),
            'transaction_status' => 2,
            'transaction_amount' => $amount,
            'transaction_category' => 4,
            'transaction_asset' => 'USD',
            'transaction_balance_source' => $label,
            'transaction_description' => $description,
        ]);
    }

    private function balanceColumn(string $destination): string
    {
        return match ($destination) {
            'total_balance' => 'balance',
            'total_earnings' => 'earnings_balance',
            default => throw new \InvalidArgumentException('Invalid bonus destination.'),
        };
    }

    public function emailAward(BonusAward $award, string $subject, string $title): void
    {
        $user = $award->user;
        $balanceName = $award->destination === 'total_earnings' ? 'Total Earnings' : 'Total Balance';

        try {
            Notifications::create([
                'user_id' => $user->id,
                'notifications_id' => Str::random(),
                'notifications_category' => $title,
                'notifications_message' => sprintf(
                    'A $%s %s bonus was credited to your %s.',
                    number_format((float) $award->amount, 2),
                    $award->kind,
                    $balanceName
                ),
                'notifications_status' => 'Active',
            ]);
        } catch (\Throwable $exception) {
            report($exception);
        }

        try {
            Mail::to($user->email)->send(new AppMail($subject, [
                'name' => trim($user->first_name . ' ' . $user->last_name),
                'title' => $title,
                'message' => sprintf(
                    'A bonus of $%s was credited to your %s. %s',
                    number_format((float) $award->amount, 2),
                    $balanceName,
                    $award->kind === 'referral' ? 'Thank you for referring a new member.' : 'Welcome to the platform.'
                ),
            ]));
        } catch (\Throwable) {
            // Financial credit is complete; email delivery must not roll it back.
        }
    }
}
