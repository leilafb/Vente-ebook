<?php

namespace App\Services;

use App\Models\Order;
use App\Models\ReferralCommission;
use App\Models\User;
use Illuminate\Support\Str;

class ReferralService
{
    public function ensureReferralCode(User $user): void
    {
        if (!empty($user->referral_code)) return;

        do {
            $code = strtoupper(Str::random(10));
        } while (User::query()->where('referral_code', $code)->exists());

        $user->forceFill(['referral_code' => $code])->save();
    }

    public function assignReferrer(User $user, ?string $refCode): void
    {
        if (!$refCode) return;
        if ($user->referred_by_user_id) return; // déjà parrainé

        $referrer = User::query()->where('referral_code', $refCode)->first();
        if (!$referrer) return;

        // self-referral interdit
        if ($referrer->id === $user->id) return;

        $user->forceFill(['referred_by_user_id' => $referrer->id])->save();
    }

    public function createCommissionForPaidOrder(Order $order): void
    {
        $buyer = $order->user;
        if (!$buyer?->referred_by_user_id) return;

        // éviter doublon
        if (ReferralCommission::query()->where('order_id', $order->id)->exists()) return;

        $referrer = User::find($buyer->referred_by_user_id);
        if (!$referrer) return;

        $type = config('referrals.type', 'percent');
        $currency = $order->currency ?? config('referrals.currency', 'TND');

        $amount = 0;
        if ($type === 'fixed') {
            $amount = (float) config('referrals.fixed_amount', 0);
        } else {
            $pct = (float) config('referrals.percent', 0);
            $amount = round(((float)$order->total_amount) * ($pct / 100), 2);
        }

        $approveAfter = (int) config('referrals.approve_after_days', 0);
        $status = $approveAfter > 0 ? 'pending' : 'approved';
        $approvedAt = $approveAfter > 0 ? null : now();

        ReferralCommission::create([
            'referrer_user_id' => $referrer->id,
            'referred_user_id' => $buyer->id,
            'order_id' => $order->id,
            'amount' => $amount,
            'currency' => $currency,
            'status' => $status,
            'approved_at' => $approvedAt,
        ]);
    }
}