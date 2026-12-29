<?php

namespace App\Services;

use App\Models\Coupon;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class CouponService
{
    public function findUsable(string $code, bool $lockForUpdate = false): Coupon
    {
        $query = Coupon::query()->where('code', Str::upper(trim($code)));

        if ($lockForUpdate) {
            $query->lockForUpdate();
        }

        $coupon = $query->first();

        if (
            $coupon === null
            || ! $coupon->is_active
            || ($coupon->expires_at !== null && $coupon->expires_at->isBefore(today()))
        ) {
            throw ValidationException::withMessages([
                'coupon_code' => 'This coupon is invalid, inactive, or expired.',
            ]);
        }

        return $coupon;
    }

    public function discountCents(Coupon $coupon, int $subtotalCents): int
    {
        $subtotalCents = max(0, $subtotalCents);

        return min(
            $subtotalCents,
            (int) round($subtotalCents * (float) $coupon->discount_percent / 100),
        );
    }
}
