<?php

use Illuminate\Support\Facades\Route;

if (! function_exists('wa_url')) {
    /**
     * Build a WhatsApp click-to-chat URL using the configured villa number.
     */
    function wa_url(?string $message = null): string
    {
        $contact = config('site.contact');
        $text = $message ?: $contact['whatsapp_text'];

        return 'https://wa.me/' . $contact['whatsapp'] . '?text=' . rawurlencode($text);
    }
}

if (! function_exists('tel_url')) {
    /**
     * Build a telephone link from the configured villa number.
     */
    function tel_url(): string
    {
        return 'tel:' . config('site.contact.phone_link');
    }
}

if (! function_exists('current_route')) {
    /**
     * The current route name, or null when not on a named route.
     */
    function current_route(): ?string
    {
        return Route::currentRouteName();
    }
}
