<?php

namespace App\Http\Controllers;

use App\Services\Seo\SeoManager;
use Illuminate\Http\Response;

class SitemapController extends Controller
{
    public function index(SeoManager $seo): Response
    {
        $urls = [];

        foreach (SeoManager::pageKeys() as $key) {
            $meta = $seo->resolve($key);

            $urls[] = [
                'loc' => $meta['canonical'],
                'lastmod' => now()->toDateString(),
                'changefreq' => $key === 'home' ? 'weekly' : 'monthly',
                'priority' => $key === 'home' ? '1.0' : '0.8',
                'image' => $meta['og_image'] ?? null,
                'title' => $meta['image_alt'] ?: $meta['title'],
            ];
        }

        return response()
            ->view('sitemap', ['urls' => $urls])
            ->header('Content-Type', 'application/xml; charset=UTF-8');
    }

    public function robots(): Response
    {
        $body = implode("\n", [
            'User-agent: *',
            'Allow: /',
            'Disallow: /admin',
            '',
            'Sitemap: '.url('/sitemap.xml'),
            '',
        ]);

        return response($body, 200)->header('Content-Type', 'text/plain; charset=UTF-8');
    }
}
