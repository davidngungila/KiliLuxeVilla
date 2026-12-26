<?php

namespace App\Services\Mis;

use App\Models\Reservation;
use App\Models\ReservationBlock;

/**
 * Prevents double bookings for the single villa (M2).
 */
class AvailabilityService
{
    /**
     * @return array{available:bool, message:?string, conflicts:array}
     */
    public function check(string $checkIn, string $checkOut, ?int $ignoreId = null): array
    {
        if ($checkOut <= $checkIn) {
            return ['available' => false, 'message' => 'Check-out must be after check-in.', 'conflicts' => []];
        }

        $clash = Reservation::clashes($checkIn, $checkOut, $ignoreId);

        if ($clash['reservations']->isNotEmpty()) {
            $refs = $clash['reservations']->pluck('reference')->implode(', ');

            return [
                'available' => false,
                'message' => "Dates overlap booking(s) {$refs}.",
                'conflicts' => $clash['reservations']->all(),
            ];
        }

        if ($clash['blocks']->isNotEmpty()) {
            $block = $clash['blocks']->first();

            return [
                'available' => false,
                'message' => 'Dates overlap a '.$block->typeLabel().' block.',
                'conflicts' => $clash['blocks']->all(),
            ];
        }

        return ['available' => true, 'message' => null, 'conflicts' => []];
    }

    /**
     * Occupied (booked / blocked) date ranges between two dates, for the calendar UI.
     *
     * @return array{reservations:\Illuminate\Support\Collection, blocks:\Illuminate\Support\Collection}
     */
    public function range(string $from, string $to): array
    {
        return [
            'reservations' => Reservation::active()
                ->where('check_in', '<', $to)
                ->where('check_out', '>', $from)
                ->get(),
            'blocks' => ReservationBlock::where('start_date', '<', $to)
                ->where('end_date', '>', $from)
                ->get(),
        ];
    }
}
