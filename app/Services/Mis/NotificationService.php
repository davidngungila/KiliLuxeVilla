<?php

namespace App\Services\Mis;

use App\Models\Guest;
use App\Models\MessageTemplate;
use App\Models\NotificationOut;
use App\Models\Reservation;
use Illuminate\Support\Str;

/**
 * Message dispatch & templating (M13). Renders a template and records an
 * outbound notification. Actual SMS/email gateways plug in where noted.
 */
class NotificationService
{
    /**
     * Available merge tokens for templates.
     *
     * @return array<string,string>
     */
    public function tokensForReservation(?Reservation $res): array
    {
        $brand = config('site.brand');
        $contact = config('site.contact', []);

        $tokens = [
            'site_name' => $brand['name'] ?? 'Kili Luxe Villa',
            'phone' => $contact['phone'] ?? '',
            'email' => $contact['email'] ?? '',
            'check_in_time' => setting('check_in_time', '14:00'),
            'check_out_time' => setting('check_out_time', '10:00'),
            'wifi_name' => setting('wifi_name', ''),
            'wifi_password' => setting('wifi_password', ''),
            'directions' => setting('directions', ''),
        ];

        if ($res) {
            $tokens += [
                'guest_name' => $res->guest_name,
                'reference' => $res->reference,
                'check_in' => $res->check_in?->format('j M Y'),
                'check_out' => $res->check_out?->format('j M Y'),
                'nights' => (string) $res->nights,
                'total' => money($res->total, $res->currency),
                'balance' => money($res->balance, $res->currency),
            ];
        }

        return $tokens;
    }

    public function render(MessageTemplate $template, array $tokens): string
    {
        return $template->render($tokens);
    }

    /**
     * Dispatch a templated message to a guest for a reservation.
     */
    public function send(
        string $templateKey,
        ?Reservation $reservation = null,
        ?Guest $guest = null,
        ?string $channel = null,
        ?string $recipient = null,
        ?string $locale = null,
    ): ?NotificationOut {
        $guest ??= $reservation?->guest;

        $query = MessageTemplate::where('key', $templateKey);
        if ($locale) {
            $query->where('locale', $locale);
        }
        $template = $query->first() ?? MessageTemplate::where('key', $templateKey)->first();

        if (! $template) {
            return null;
        }

        $channel ??= $template->channel;
        $tokens = $this->tokensForReservation($reservation);
        $body = $template->render($tokens);

        $recipient ??= match ($channel) {
            'sms', 'whatsapp' => $guest?->phone ?? $reservation?->guest_phone,
            default => $guest?->email ?? $reservation?->guest_email,
        };

        $notification = NotificationOut::create([
            'reservation_id' => $reservation?->id,
            'guest_id' => $guest?->id,
            'template_key' => $templateKey,
            'channel' => $channel,
            'recipient' => $recipient,
            'message' => $body,
            'status' => $recipient ? 'sent' : 'failed',
            'error' => $recipient ? null : 'No recipient on file.',
            'sent_at' => $recipient ? now() : null,
        ]);

        audit_log('notification.sent', $notification, Str::limit('Sent "'.$template->name.'" via '.$channel, 120));

        return $notification;
    }

    /**
     * WhatsApp click-to-chat deep link with a pre-filled message.
     */
    public function whatsappLink(?string $phone, string $message): string
    {
        $phone = preg_replace('/[^0-9]/', '', (string) $phone);

        return 'https://wa.me/'.$phone.'?text='.rawurlencode($message);
    }
}
