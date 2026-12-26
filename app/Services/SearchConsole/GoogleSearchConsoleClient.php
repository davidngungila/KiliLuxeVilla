<?php

namespace App\Services\SearchConsole;

use Illuminate\Support\Facades\Http;
use RuntimeException;

class GoogleSearchConsoleClient
{
    public function configured(): bool
    {
        return filled(config('services.google.gsc_site'))
            && filled(config('services.google.service_account_json'));
    }

    public function site(): string
    {
        return (string) config('services.google.gsc_site');
    }

    /**
     * Query the Search Analytics API.
     *
     * @param  array<int, string>  $dimensions
     * @return array<int, array<string, mixed>>
     */
    public function query(string $startDate, string $endDate, array $dimensions = ['query'], int $rowLimit = 500): array
    {
        if (! $this->configured()) {
            throw new RuntimeException('Google Search Console is not configured. Set GOOGLE_GSC_SITE and GOOGLE_SERVICE_ACCOUNT_JSON.');
        }

        $response = Http::withToken($this->accessToken())
            ->acceptJson()
            ->post(
                'https://searchconsole.googleapis.com/webmasters/v3/sites/'.rawurlencode($this->site()).'/searchAnalytics/query',
                [
                    'startDate' => $startDate,
                    'endDate' => $endDate,
                    'dimensions' => $dimensions,
                    'rowLimit' => $rowLimit,
                ],
            );

        if ($response->failed()) {
            throw new RuntimeException('Search Console API error: '.$response->body());
        }

        return $response->json('rows', []);
    }

    protected function accessToken(): string
    {
        $key = $this->serviceAccount();
        $now = time();

        $claims = [
            'iss' => $key['client_email'],
            'scope' => 'https://www.googleapis.com/auth/webmasters.readonly',
            'aud' => 'https://oauth2.googleapis.com/token',
            'iat' => $now,
            'exp' => $now + 3600,
        ];

        $signingInput = $this->base64Url(json_encode(['alg' => 'RS256', 'typ' => 'JWT']))
            .'.'.$this->base64Url(json_encode($claims));

        $signature = '';

        if (! openssl_sign($signingInput, $signature, $key['private_key'], OPENSSL_ALGO_SHA256)) {
            throw new RuntimeException('Unable to sign the Google service-account JWT.');
        }

        $assertion = $signingInput.'.'.$this->base64Url($signature);

        $response = Http::asForm()->post('https://oauth2.googleapis.com/token', [
            'grant_type' => 'urn:ietf:params:oauth:grant-type:jwt-bearer',
            'assertion' => $assertion,
        ]);

        if ($response->failed() || ! $response->json('access_token')) {
            throw new RuntimeException('Google OAuth error: '.$response->body());
        }

        return (string) $response->json('access_token');
    }

    /**
     * @return array<string, mixed>
     */
    protected function serviceAccount(): array
    {
        $raw = (string) config('services.google.service_account_json');
        $json = is_file($raw) ? (string) file_get_contents($raw) : $raw;
        $key = json_decode($json, true);

        if (! is_array($key) || empty($key['client_email']) || empty($key['private_key'])) {
            throw new RuntimeException('Invalid Google service-account JSON (missing client_email/private_key).');
        }

        return $key;
    }

    protected function base64Url(string $data): string
    {
        return rtrim(strtr(base64_encode($data), '+/', '-_'), '=');
    }
}
