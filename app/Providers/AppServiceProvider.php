<?php

namespace App\Providers;

use App\Models\Setting;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        $this->configureMailFromSettings();
    }

    /**
     * Apply the saved "Communication" settings to Laravel's mailer so outbound
     * email uses the credentials configured in the admin panel.
     */
    protected function configureMailFromSettings(): void
    {
        try {
            if (! (bool) Setting::get('email_enabled', '1')) {
                config(['mail.default' => 'log']);

                return;
            }

            $host = Setting::get('mail_host');

            if (! $host) {
                return;
            }

            $encryption = (string) Setting::get('mail_encryption', 'tls');

            config([
                'mail.default' => (string) Setting::get('mail_mailer', 'smtp'),
                'mail.mailers.smtp.host' => $host,
                'mail.mailers.smtp.port' => (int) Setting::get('mail_port', 587),
                'mail.mailers.smtp.username' => Setting::get('mail_username'),
                'mail.mailers.smtp.password' => setting_secret('mail_password'),
                // Laravel 13 uses the transport scheme; keep both keys in sync.
                'mail.mailers.smtp.scheme' => match ($encryption) {
                    'ssl' => 'smtps',
                    'tls' => 'smtp',
                    default => null,
                },
                'mail.mailers.smtp.encryption' => $encryption ?: null,
                'mail.from.address' => Setting::get('mail_from_address', config('mail.from.address')),
                'mail.from.name' => Setting::get('mail_from_name', config('mail.from.name')),
            ]);
        } catch (\Throwable $e) {
            // Settings table not ready (e.g. before migrations) — keep env defaults.
        }
    }
}
