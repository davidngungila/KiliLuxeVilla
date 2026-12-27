<?php

use Illuminate\Support\Facades\Crypt;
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

if (! function_exists('encrypt_id')) {
    /**
     * Encrypt a numeric id into a URL-safe token for use in route segments.
     * Every admin/MIS id that appears in a URL must pass through here.
     */
    function encrypt_id(int|string|null $id): ?string
    {
        if ($id === null || $id === '') {
            return null;
        }

        return rtrim(strtr(Crypt::encryptString((string) $id), '+/', '-_'), '=');
    }
}

if (! function_exists('decrypt_id')) {
    /**
     * Decrypt a URL-safe token back into its original id, or null when invalid.
     */
    function decrypt_id(?string $token): ?string
    {
        if (! $token) {
            return null;
        }

        $b64 = strtr($token, '-_', '+/');
        $b64 .= str_repeat('=', (4 - strlen($b64) % 4) % 4);

        try {
            return Crypt::decryptString($b64);
        } catch (\Throwable $e) {
            return null;
        }
    }
}

if (! function_exists('setting')) {
    /**
     * Read a persisted system setting (M16) with an optional fallback.
     */
    function setting(string $key, mixed $default = null): mixed
    {
        return \App\Models\Setting::get($key, $default);
    }
}

if (! function_exists('setting_secret')) {
    /**
     * Read an encrypted system setting (credentials/API keys) and decrypt it.
     */
    function setting_secret(string $key, mixed $default = null): mixed
    {
        $raw = \App\Models\Setting::get($key);

        if ($raw === null || $raw === '') {
            return $default;
        }

        try {
            return \Illuminate\Support\Facades\Crypt::decryptString($raw);
        } catch (\Throwable $e) {
            return $default;
        }
    }
}

if (! function_exists('money')) {
    /**
     * Format a monetary amount using the configured currency.
     */
    function money(float|int|string|null $amount, ?string $currency = null): string
    {
        $currency = $currency ?: (string) setting('currency', 'USD');

        $symbol = [
            'USD' => '$',
            'TZS' => 'TSh ',
            'EUR' => '€',
            'GBP' => '£',
            'KES' => 'KSh ',
        ][$currency] ?? ($currency . ' ');

        return $symbol . number_format((float) $amount, 2);
    }
}

if (! function_exists('audit_log')) {
    /**
     * Record an audit-log entry for an important action (M15).
     */
    function audit_log(string $action, mixed $subject = null, ?string $description = null): void
    {
        \App\Models\AuditLog::record($action, $subject, $description);
    }
}
