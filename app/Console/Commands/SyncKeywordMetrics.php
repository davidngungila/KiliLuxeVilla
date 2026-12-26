<?php

namespace App\Console\Commands;

use App\Services\SearchConsole\KeywordMetricsSyncer;
use Illuminate\Console\Command;

class SyncKeywordMetrics extends Command
{
    protected $signature = 'seo:sync-keywords {--days=7 : Number of days in the reporting window}';

    protected $description = 'Pull keyword position, impressions, clicks and CTR from Google Search Console.';

    public function handle(KeywordMetricsSyncer $syncer): int
    {
        $result = $syncer->sync((int) $this->option('days'));

        $this->{$result['ok'] ? 'info' : 'error'}($result['message']);

        return $result['ok'] ? self::SUCCESS : self::FAILURE;
    }
}
