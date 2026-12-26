<?php

namespace App\Services\Mis;

use App\Models\Reservation;
use App\Models\ReservationBlock;
use Carbon\CarbonImmutable;

/**
 * iCal (RFC 5545) export & import helpers for calendar synchronisation (M2).
 */
class IcalService
{
    public function feedForRange(?string $from = null, ?string $to = null): string
    {
        $from = $from ? CarbonImmutable::parse($from) : CarbonImmutable::today()->subMonths(6);
        $to = $to ? CarbonImmutable::parse($to) : CarbonImmutable::today()->addMonths(12);

        $lines = [
            'BEGIN:VCALENDAR',
            'VERSION:2.0',
            'PRODID:-//Kili Luxe Villa//MIS//EN',
            'CALSCALE:GREGORIAN',
            'METHOD:PUBLISH',
            'X-WR-CALNAME:Kili Luxe Villa Availability',
        ];

        $reservations = Reservation::active()
            ->where('check_in', '<', $to)
            ->where('check_out', '>', $from)
            ->get();

        foreach ($reservations as $res) {
            $lines = array_merge($lines, $this->reservationEvent($res, 'Booked — '.$res->reference));
        }

        $blocks = ReservationBlock::where('start_date', '<', $to)
            ->where('end_date', '>', $from)
            ->get();

        foreach ($blocks as $block) {
            $lines[] = 'BEGIN:VEVENT';
            $lines[] = 'UID:block-'.$block->id.'@kililuxevilla.com';
            $lines[] = 'DTSTAMP:'.now()->utc()->format('Ymd\THis\Z');
            $lines[] = 'DTSTART;VALUE=DATE:'.$block->start_date->format('Ymd');
            $lines[] = 'DTEND;VALUE=DATE:'.$block->end_date->format('Ymd');
            $lines[] = 'SUMMARY:'.$this->escape($block->typeLabel());
            $lines[] = 'DESCRIPTION:'.$this->escape((string) $block->reason);
            $lines[] = 'END:VEVENT';
        }

        $lines[] = 'END:VCALENDAR';

        return implode("\r\n", $lines)."\r\n";
    }

    /**
     * @return array<int,string>
     */
    public function reservationEvent(Reservation $res, ?string $summary = null): array
    {
        return [
            'BEGIN:VEVENT',
            'UID:reservation-'.$res->id.'@kililuxevilla.com',
            'DTSTAMP:'.now()->utc()->format('Ymd\THis\Z'),
            'DTSTART;VALUE=DATE:'.$res->check_in->format('Ymd'),
            'DTEND;VALUE=DATE:'.$res->check_out->format('Ymd'),
            'SUMMARY:'.$this->escape($summary ?? ('Reserved — '.$res->reference)),
            'DESCRIPTION:'.$this->escape($res->guest_name.' · '.$res->statusLabel()),
            'STATUS:'.($res->status === 'cancelled' ? 'CANCELLED' : 'CONFIRMED'),
            'END:VEVENT',
        ];
    }

    public function singleEvent(Reservation $res): string
    {
        $lines = array_merge(
            ['BEGIN:VCALENDAR', 'VERSION:2.0', 'PRODID:-//Kili Luxe Villa//MIS//EN', 'CALSCALE:GREGORIAN', 'METHOD:PUBLISH'],
            $this->reservationEvent($res),
            ['END:VCALENDAR'],
        );

        return implode("\r\n", $lines)."\r\n";
    }

    /**
     * Minimal VEVENT parser for importing external feeds (Airbnb / Booking.com).
     *
     * @return array<int,array{uid:?string,start:?string,end:?string,summary:?string}>
     */
    public function parse(string $ical): array
    {
        $events = [];
        $current = null;

        foreach (preg_split('/\r\n|\n|\r/', $ical) as $line) {
            $line = trim($line);

            if ($line === 'BEGIN:VEVENT') {
                $current = ['uid' => null, 'start' => null, 'end' => null, 'summary' => null];
            } elseif ($line === 'END:VEVENT') {
                if ($current) {
                    $events[] = $current;
                }
                $current = null;
            } elseif ($current !== null && str_contains($line, ':')) {
                [$key, $value] = explode(':', $line, 2);
                $key = strtoupper(trim(explode(';', $key)[0]));
                if ($key === 'UID') {
                    $current['uid'] = $value;
                } elseif ($key === 'DTSTART') {
                    $current['start'] = $this->normaliseDate($value);
                } elseif ($key === 'DTEND') {
                    $current['end'] = $this->normaliseDate($value);
                } elseif ($key === 'SUMMARY') {
                    $current['summary'] = $value;
                }
            }
        }

        return $events;
    }

    protected function normaliseDate(string $value): ?string
    {
        $value = preg_replace('/[^0-9]/', '', $value);

        return strlen($value) >= 8
            ? substr($value, 0, 4).'-'.substr($value, 4, 2).'-'.substr($value, 6, 2)
            : null;
    }

    protected function escape(string $value): string
    {
        return str_replace([',', ';', "\n"], ['\\,', '\\;', '\\n'], $value);
    }
}
