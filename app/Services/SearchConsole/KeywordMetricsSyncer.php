<?php

namespace App\Services\SearchConsole;

use App\Models\Keyword;
use App\Models\KeywordMetric;
use Carbon\CarbonImmutable;
use Throwable;

class KeywordMetricsSyncer
{
    public function __construct(private GoogleSearchConsoleClient $client) {}

    public function configured(): bool
    {
        return $this->client->configured();
    }

    /**
     * Pull real position/impressions/clicks/CTR from Search Console and store a dated snapshot per keyword.
     *
     * @return array{ok: bool, updated: int, message: string}
     */
    public function sync(int $days = 7): array
    {
        if (! $this->client->configured()) {
            return [
                'ok' => false,
                'updated' => 0,
                'message' => 'Google Search Console is not configured yet. Add GOOGLE_GSC_SITE and GOOGLE_SERVICE_ACCOUNT_JSON to .env.',
            ];
        }

        $keywordCount = Keyword::count();

        if ($keywordCount === 0) {
            return ['ok' => false, 'updated' => 0, 'message' => 'No keywords to sync yet.'];
        }

        try {
            $end = CarbonImmutable::yesterday();
            $start = $end->subDays(max(0, $days - 1));

            $rows = $this->client->query($start->toDateString(), $end->toDateString());
        } catch (Throwable $e) {
            return ['ok' => false, 'updated' => 0, 'message' => 'Search Console sync failed: '.$e->getMessage()];
        }

        $byPhrase = [];

        foreach ($rows as $row) {
            $phrase = mb_strtolower(trim((string) ($row['keys'][0] ?? '')));

            if ($phrase !== '') {
                $byPhrase[$phrase] = $row;
            }
        }

        $updated = 0;

        foreach (Keyword::all() as $keyword) {
            $row = $byPhrase[mb_strtolower(trim($keyword->phrase))] ?? null;

            if (! $row) {
                continue;
            }

            KeywordMetric::updateOrCreate(
                ['keyword_id' => $keyword->id, 'date' => $end->toDateString(), 'source' => 'search_console'],
                [
                    'position' => round((float) ($row['position'] ?? 0), 2),
                    'impressions' => (int) ($row['impressions'] ?? 0),
                    'clicks' => (int) ($row['clicks'] ?? 0),
                    'ctr' => round((float) ($row['ctr'] ?? 0), 6),
                ],
            );

            $updated++;
        }

        cache()->forever('gsc.last_sync', now()->toDateTimeString());

        return [
            'ok' => true,
            'updated' => $updated,
            'message' => "Synced metrics for {$updated} of {$keywordCount} keywords from Search Console.",
        ];
    }
}
