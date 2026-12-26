<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\SeoMeta;
use App\Services\Seo\SeoManager;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class SeoController extends Controller
{
    public function index(SeoManager $seo): View
    {
        $pages = collect(SeoManager::pageKeys())
            ->map(fn (string $key) => $seo->resolve($key))
            ->all();

        return view('admin.seo.index', compact('pages'));
    }

    public function edit(SeoManager $seo, string $pageKey): View
    {
        $this->ensurePage($pageKey);

        return view('admin.seo.edit', [
            'meta' => $seo->resolve($pageKey),
            'record' => SeoMeta::firstWhere('page_key', $pageKey),
            'pageKey' => $pageKey,
            'pages' => SeoManager::pageKeys(),
        ]);
    }

    public function update(Request $request, SeoManager $seo, string $pageKey): RedirectResponse
    {
        $this->ensurePage($pageKey);

        $data = $request->validate([
            'slug' => ['nullable', 'string', 'max:255'],
            'title' => ['required', 'string', 'max:255'],
            'meta_description' => ['required', 'string', 'max:500'],
            'focus_keyword' => ['nullable', 'string', 'max:255'],
            'secondary_keywords' => ['nullable', 'string', 'max:1000'],
            'canonical_url' => ['nullable', 'url', 'max:255'],
            'robots' => ['required', Rule::in(['index,follow', 'index,nofollow', 'noindex,follow', 'noindex,nofollow'])],
            'og_title' => ['nullable', 'string', 'max:255'],
            'og_description' => ['nullable', 'string', 'max:500'],
            'og_image' => ['nullable', 'string', 'max:500'],
            'twitter_card' => ['required', Rule::in(['summary', 'summary_large_image'])],
            'twitter_title' => ['nullable', 'string', 'max:255'],
            'twitter_description' => ['nullable', 'string', 'max:500'],
            'twitter_image' => ['nullable', 'string', 'max:500'],
            'image_alt' => ['nullable', 'string', 'max:255'],
            'schema_type' => ['nullable', 'string', 'max:100'],
            'schema_markup' => ['nullable', 'string'],
            'header_scripts' => ['nullable', 'string'],
        ]);

        $data['page_key'] = $pageKey;
        $data['label'] = $seo->defaults($pageKey)['label'];
        $data['secondary_keywords'] = $this->splitKeywords($request->input('secondary_keywords'));
        $data['schema_markup'] = $this->decodeSchema($request->input('schema_markup'));

        SeoMeta::updateOrCreate(['page_key' => $pageKey], $data);

        return redirect()
            ->route('admin.seo.edit', $pageKey)
            ->with('success', 'SEO settings saved for "'.$data['label'].'".');
    }

    protected function ensurePage(string $pageKey): void
    {
        abort_unless(in_array($pageKey, SeoManager::pageKeys(), true), 404);
    }

    /**
     * @return array<int, string>
     */
    protected function splitKeywords(?string $value): array
    {
        return collect(explode(',', (string) $value))
            ->map(fn ($k) => trim($k))
            ->filter()
            ->unique()
            ->values()
            ->all();
    }

    /**
     * @return array<string, mixed>|null
     */
    protected function decodeSchema(?string $value): ?array
    {
        $value = trim((string) $value);

        if ($value === '') {
            return null;
        }

        $decoded = json_decode($value, true);

        return is_array($decoded) ? $decoded : null;
    }
}
