<?php

namespace Database\Seeders;

use App\Models\SeoMeta;
use Illuminate\Database\Seeder;

class SeoMetaSeeder extends Seeder
{
    public function run(): void
    {
        foreach (config('seo.pages', []) as $pageKey => $page) {
            SeoMeta::updateOrCreate(
                ['page_key' => $pageKey],
                [
                    'label' => $page['label'] ?? ucfirst($pageKey),
                    'title' => $page['title'] ?? null,
                    'meta_description' => $page['description'] ?? null,
                    'focus_keyword' => $page['focus_keyword'] ?? null,
                    'secondary_keywords' => $page['secondary_keywords'] ?? [],
                    'robots' => config('seo.default_robots', 'index,follow'),
                    'schema_type' => $page['schema_type'] ?? 'WebPage',
                ],
            );
        }

        $this->command?->info('Seeded SEO defaults for '.count(config('seo.pages', [])).' pages.');
    }
}
