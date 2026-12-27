<?php

namespace App\Services\Seo;

use App\Models\SeoMeta;
use Throwable;

class SeoManager
{
    public function __construct(private SchemaBuilder $schema) {}

    /**
     * All manageable page keys.
     *
     * @return array<int, string>
     */
    public static function pageKeys(): array
    {
        return array_keys(config('seo.pages', []));
    }

    public function isManageablePage(?string $pageKey): bool
    {
        return $pageKey !== null && array_key_exists($pageKey, config('seo.pages', []));
    }

    /**
     * Config-level defaults for a page (pre-DB).
     *
     * @return array<string, mixed>
     */
    public function defaults(string $pageKey): array
    {
        $pages = config('seo.pages', []);
        $page = $pages[$pageKey] ?? ($pages['home'] ?? []);

        return [
            'page_key' => $pageKey,
            'label' => $page['label'] ?? ucfirst($pageKey),
            'route' => $page['route'] ?? $pageKey,
            'slug' => null,
            'title' => $page['title'] ?? config('site.brand.name'),
            'meta_description' => $page['description'] ?? config('site.brand.description'),
            'focus_keyword' => $page['focus_keyword'] ?? null,
            'secondary_keywords' => $page['secondary_keywords'] ?? [],
            'canonical_url' => null,
            'robots' => config('seo.default_robots', 'index,follow'),
            'og_title' => null,
            'og_description' => null,
            'og_image' => null,
            'twitter_card' => 'summary_large_image',
            'twitter_title' => null,
            'twitter_description' => null,
            'twitter_image' => null,
            'image_alt' => null,
            'schema_type' => $page['schema_type'] ?? 'WebPage',
            'schema_markup' => null,
            'header_scripts' => null,
        ];
    }

    /**
     * Merge DB overrides onto defaults and derive all computed fields.
     *
     * @return array<string, mixed>
     */
    public function resolve(string $pageKey): array
    {
        $meta = $this->defaults($pageKey);
        $record = SeoMeta::firstWhere('page_key', $pageKey);

        if ($record) {
            foreach ($meta as $key => $default) {
                $value = $record->getAttribute($key);
                if (! is_null($value) && $value !== '' && $value !== []) {
                    $meta[$key] = $value;
                }
            }
        }

        $brand = config('site.brand');
        $meta['title'] = $meta['title'] ?: $brand['name'];
        $meta['meta_description'] = $meta['meta_description'] ?: $brand['description'];
        $meta['description'] = $meta['meta_description'];
        $meta['canonical'] = $meta['canonical_url'] ?: $this->routeUrl($meta['route']);
        $meta['slug'] = $meta['slug'] ?: $this->path($meta['route']);
        $meta['og_title'] = $meta['og_title'] ?: $meta['title'];
        $meta['og_description'] = $meta['og_description'] ?: $meta['description'];
        $meta['og_image'] = $meta['og_image'] ?: $this->defaultImage();
        $meta['twitter_title'] = $meta['twitter_title'] ?: $meta['og_title'];
        $meta['twitter_description'] = $meta['twitter_description'] ?: $meta['og_description'];
        $meta['twitter_image'] = $meta['twitter_image'] ?: $meta['og_image'];

        // Keyword meta and Open Graph / Twitter refinements.
        $meta['keywords'] = collect([$meta['focus_keyword'], ...(array) $meta['secondary_keywords']])
            ->map(fn ($keyword) => trim((string) $keyword))
            ->filter()
            ->unique()
            ->values()
            ->all();
        $meta['og_type'] = $this->ogType($meta['schema_type']);
        $meta['og_locale'] = config('seo.og_locale', 'en_US');
        $meta['image_alt'] = $meta['image_alt'] ?: $meta['title'];
        $meta['og_image_width'] = (int) config('seo.og_image.width', 1200);
        $meta['og_image_height'] = (int) config('seo.og_image.height', 630);
        $meta['twitter_site'] = config('seo.twitter_site');

        $schema = $meta['schema_markup'] ?: $this->schema->build($pageKey, $meta);
        $meta['schema_json'] = json_encode($schema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);

        return $meta;
    }

    /**
     * Map a schema type to the closest Open Graph type.
     */
    protected function ogType(?string $schemaType): string
    {
        return match ($schemaType) {
            'Article', 'BlogPosting', 'NewsArticle' => 'article',
            'ImageGallery' => 'website',
            'ProfilePage' => 'profile',
            default => 'website',
        };
    }

    protected function routeUrl(string $route): string
    {
        try {
            return route($route);
        } catch (Throwable) {
            return url('/');
        }
    }

    protected function path(string $route): string
    {
        try {
            return '/'.ltrim((string) parse_url(route($route), PHP_URL_PATH), '/');
        } catch (Throwable) {
            return '/';
        }
    }

    protected function defaultImage(): string
    {
        $prompt = 'Luxury private pool villa exterior at golden hour, tropical garden, Mount Kilimanjaro on the horizon, architectural photography';

        return 'https://coresg-normal.trae.ai/api/ide/v1/text_to_image?prompt='.urlencode($prompt).'&image_size=landscape_16_9';
    }
}
