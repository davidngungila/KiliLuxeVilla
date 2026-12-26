<?php

namespace App\Services\Mis;

use App\Models\Promo;
use App\Models\RatePlan;
use Carbon\CarbonImmutable;
use Carbon\CarbonInterface;

/**
 * Single source of truth for quoting a stay (M4 rates → M2 reservations).
 */
class PricingService
{
    /**
     * Quote a stay and return a full breakdown.
     *
     * @return array{
     *     nights:int, nightly_breakdown:array<int,array{date:string,rate:float}>,
     *     room_total:float, cleaning_fee:float, extra_guest_fee:float, extras_total:float,
     *     subtotal:float, discount:float, tax:float, total:float, currency:string,
     *     promo:?Promo, promo_error:?string
     * }
     */
    public function quote(
        CarbonInterface|string $checkIn,
        CarbonInterface|string $checkOut,
        int $adults = 1,
        int $children = 0,
        ?string $promoCode = null,
        ?RatePlan $plan = null,
    ): array {
        $in = CarbonImmutable::parse($checkIn)->startOfDay();
        $out = CarbonImmutable::parse($checkOut)->startOfDay();
        $plan ??= RatePlan::current();

        $nights = max(0, $in->diffInDays($out));

        if (! $plan || $nights < 1) {
            return [
                'nights' => $nights, 'nightly_breakdown' => [], 'room_total' => 0.0,
                'cleaning_fee' => 0.0, 'extra_guest_fee' => 0.0, 'extras_total' => 0.0,
                'subtotal' => 0.0, 'discount' => 0.0, 'tax' => 0.0, 'total' => 0.0,
                'currency' => $plan->currency ?? 'USD', 'promo' => null, 'promo_error' => 'No rate plan configured.',
            ];
        }

        $breakdown = [];
        $roomTotal = 0.0;

        for ($i = 0; $i < $nights; $i++) {
            $day = $in->addDays($i);
            $rate = $plan->nightlyRateFor($day);
            $breakdown[] = ['date' => $day->format('Y-m-d'), 'rate' => $rate];
            $roomTotal += $rate;
        }

        $extraGuests = max(0, ($adults + $children) - (int) $plan->extra_guest_after);
        $extraGuestFee = $extraGuests * (float) $plan->extra_guest_fee * $nights;
        $cleaningFee = (float) $plan->cleaning_fee;

        $extrasTotal = $cleaningFee + $extraGuestFee;
        $subtotal = $roomTotal + $extrasTotal;

        /* Long-stay discount */
        $discount = 0.0;
        if ($nights >= (int) $plan->long_stay_min_nights && (float) $plan->long_stay_discount_percent > 0) {
            $discount = round($roomTotal * ((float) $plan->long_stay_discount_percent / 100), 2);
        }

        /* Promo code */
        $promo = null;
        $promoError = null;
        if ($promoCode) {
            $promo = Promo::where('code', $promoCode)->first();
            if (! $promo) {
                $promoError = 'Promo code not found.';
            } elseif (! $promo->isValidFor($nights, $subtotal)) {
                $promoError = 'Promo code is not valid for this stay.';
                $promo = null;
            } else {
                $discount += $promo->discountFor($subtotal - $discount);
            }
        }

        $taxable = max(0, $subtotal - $discount);
        $tax = round($taxable * ((float) $plan->tax_percent / 100), 2);
        $total = round($taxable + $tax, 2);

        return [
            'nights' => $nights,
            'nightly_breakdown' => $breakdown,
            'room_total' => round($roomTotal, 2),
            'cleaning_fee' => round($cleaningFee, 2),
            'extra_guest_fee' => round($extraGuestFee, 2),
            'extras_total' => round($extrasTotal, 2),
            'subtotal' => round($subtotal, 2),
            'discount' => round($discount, 2),
            'tax' => $tax,
            'total' => $total,
            'currency' => $plan->currency,
            'promo' => $promo,
            'promo_error' => $promoError,
        ];
    }
}
