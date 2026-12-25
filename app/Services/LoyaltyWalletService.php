<?php

namespace App\Services;

use App\Models\LoyaltyCoinTransaction;
use App\Models\Order;
use App\Models\Setting;
use App\Models\User;
use Illuminate\Validation\ValidationException;

class LoyaltyWalletService
{
    public function balance(User $user): int
    {
        return (int) LoyaltyCoinTransaction::query()
            ->where('user_id', $user->id)
            ->sum('coins_delta');
    }

    /**
     * @return array{
     *     balance: int,
     *     max_redeemable_coins: int,
     *     selected_coins: int,
     *     shipping_discount: string,
     *     discount_cents: int,
     *     redemption_coins: int,
     *     redemption_amount_cents: int
     * }
     */
    public function checkoutSummary(User $user, int $shippingCents, int $requestedCoins = 0): array
    {
        $rates = $this->rates();
        $balance = $this->balance($user);
        $maxRedeemableCoins = min(
            max(0, $balance),
            $this->maxRedeemableCoins($shippingCents, $rates),
        );
        $selectedCoins = min(max(0, $requestedCoins), $maxRedeemableCoins);
        $discountCents = min(
            $shippingCents,
            $this->discountCentsForCoins($selectedCoins, $rates),
        );

        return [
            'balance' => $balance,
            'max_redeemable_coins' => $maxRedeemableCoins,
            'selected_coins' => $selectedCoins,
            'shipping_discount' => $this->amount($discountCents),
            'discount_cents' => $discountCents,
            'redemption_coins' => $rates['redemption_coins'],
            'redemption_amount_cents' => $rates['redemption_amount_cents'],
        ];
    }

    public function redeemForOrder(User $user, Order $order, int $coins): int
    {
        if ($coins === 0) {
            return 0;
        }

        $lockedUser = User::query()->lockForUpdate()->findOrFail($user->id);

        if ($lockedUser->role !== 'user') {
            throw ValidationException::withMessages([
                'coins_to_redeem' => 'Only customer accounts can redeem loyalty coins.',
            ]);
        }

        $balance = $this->balance($lockedUser);
        $shippingCents = $this->cents($order->shipping);
        $rates = $this->rates();
        $maximum = min(max(0, $balance), $this->maxRedeemableCoins($shippingCents, $rates));

        if ($coins > $maximum) {
            throw ValidationException::withMessages([
                'coins_to_redeem' => 'The requested coins exceed your available balance or shipping charge.',
            ]);
        }

        $discountCents = min($shippingCents, $this->discountCentsForCoins($coins, $rates));

        if ($discountCents < 1) {
            throw ValidationException::withMessages([
                'coins_to_redeem' => 'The requested coins do not cover a shipping discount.',
            ]);
        }

        $this->record(
            $lockedUser,
            $order,
            'redeemed',
            -$coins,
            $balance - $coins,
            'Coins redeemed for a shipping discount.',
        );

        return $discountCents;
    }

    public function earnForOrder(Order $order): void
    {
        if ($order->user_id === null || LoyaltyCoinTransaction::query()
            ->where('order_id', $order->id)
            ->where('type', 'earned')
            ->exists()) {
            return;
        }

        $user = User::query()->lockForUpdate()->findOrFail($order->user_id);

        if ($user->role !== 'user') {
            return;
        }

        $rates = $this->rates();
        $eligibleSubtotal = max(0, $this->cents($order->subtotal) - $this->cents($order->discount));
        $coins = intdiv($eligibleSubtotal * $rates['earning_coins'], $rates['earning_purchase_cents']);

        if ($coins < 1) {
            return;
        }

        $balance = $this->balance($user);
        $this->record(
            $user,
            $order,
            'earned',
            $coins,
            $balance + $coins,
            'Coins earned after order delivery.',
        );
    }

    public function refundOrder(Order $order): void
    {
        if ($order->user_id === null) {
            return;
        }

        $user = User::query()->lockForUpdate()->findOrFail($order->user_id);
        $balance = $this->balance($user);
        $earned = LoyaltyCoinTransaction::query()
            ->where('order_id', $order->id)
            ->where('type', 'earned')
            ->first();

        if ($earned !== null && ! LoyaltyCoinTransaction::query()
            ->where('order_id', $order->id)
            ->where('type', 'earned_reversed')
            ->exists()) {
            $coins = (int) $earned->coins_delta;
            $balance -= $coins;
            $this->record(
                $user,
                $order,
                'earned_reversed',
                -$coins,
                $balance,
                'Earned coins reversed after order cancellation or refund.',
            );
        }

        $redeemed = LoyaltyCoinTransaction::query()
            ->where('order_id', $order->id)
            ->where('type', 'redeemed')
            ->first();

        if ($redeemed !== null && ! LoyaltyCoinTransaction::query()
            ->where('order_id', $order->id)
            ->where('type', 'redeemed_refunded')
            ->exists()) {
            $coins = abs((int) $redeemed->coins_delta);
            $balance += $coins;
            $this->record(
                $user,
                $order,
                'redeemed_refunded',
                $coins,
                $balance,
                'Redeemed coins returned after order cancellation or refund.',
            );
        }
    }

    /**
     * @return array{earning_purchase_cents: int, earning_coins: int, redemption_coins: int, redemption_amount_cents: int}
     */
    private function rates(): array
    {
        $setting = Setting::query()->first();

        return [
            'earning_purchase_cents' => $this->cents($setting?->coin_earning_purchase_amount ?? '100.00'),
            'earning_coins' => (int) ($setting?->coin_earning_coins ?? 10),
            'redemption_coins' => (int) ($setting?->coin_redemption_coins ?? 10),
            'redemption_amount_cents' => $this->cents($setting?->coin_redemption_amount ?? '1.00'),
        ];
    }

    /**
     * @param  array{earning_purchase_cents: int, earning_coins: int, redemption_coins: int, redemption_amount_cents: int}  $rates
     */
    private function maxRedeemableCoins(int $shippingCents, array $rates): int
    {
        if ($shippingCents < 1) {
            return 0;
        }

        return intdiv(
            (($shippingCents + 1) * $rates['redemption_coins']) - 1,
            $rates['redemption_amount_cents'],
        );
    }

    /**
     * @param  array{earning_purchase_cents: int, earning_coins: int, redemption_coins: int, redemption_amount_cents: int}  $rates
     */
    private function discountCentsForCoins(int $coins, array $rates): int
    {
        if ($coins < 1) {
            return 0;
        }

        return intdiv($coins * $rates['redemption_amount_cents'], $rates['redemption_coins']);
    }

    private function record(
        User $user,
        Order $order,
        string $type,
        int $coinsDelta,
        int $balanceAfter,
        string $description,
    ): void {
        LoyaltyCoinTransaction::query()->create([
            'user_id' => $user->id,
            'order_id' => $order->id,
            'type' => $type,
            'coins_delta' => $coinsDelta,
            'balance_after' => $balanceAfter,
            'description' => $description,
        ]);
    }

    private function cents(string|int|float|null $amount): int
    {
        return (int) round((float) $amount * 100);
    }

    private function amount(int $cents): string
    {
        return number_format($cents / 100, 2, '.', '');
    }
}
