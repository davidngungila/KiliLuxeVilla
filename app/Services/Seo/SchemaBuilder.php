<?php

namespace App\Services\Seo;

class SchemaBuilder
{
    /**
     * Build a JSON-LD @graph for the given page.
     *
     * @param  array<string, mixed>  $meta  Resolved SEO meta for the page.
     * @return array<string, mixed>
     */
    public function build(string $pageKey, array $meta): array
    {
        $brand = config('site.brand');
        $contact = config('site.contact');
        $social = array_values(array_filter(config('site.social', [])));
        $home = url('/');
        $url = $meta['canonical'];
        $image = $meta['og_image'];

        $graph = [];

        $graph[] = $this->filter([
            '@type' => 'Organization',
            '@id' => $home.'#organization',
            'name' => $brand['name'],
            'url' => $home,
            'description' => $brand['description'],
            'email' => $contact['email'],
            'telephone' => $contact['phone'],
            'address' => $this->address(),
            'sameAs' => $social ?: null,
        ]);

        $graph[] = $this->filter([
            '@type' => 'WebSite',
            '@id' => $home.'#website',
            'url' => $home,
            'name' => $brand['name'],
            'publisher' => ['@id' => $home.'#organization'],
        ]);

        $graph[] = $this->filter([
            '@type' => $this->pageType($meta['schema_type'] ?? null),
            '@id' => $url.'#webpage',
            'url' => $url,
            'name' => $meta['title'],
            'description' => $meta['description'],
            'isPartOf' => ['@id' => $home.'#website'],
            'inLanguage' => config('app.locale', 'en'),
            'primaryImageOfPage' => $image ? ['@type' => 'ImageObject', 'url' => $image] : null,
        ]);

        if (($meta['schema_type'] ?? null) === 'LodgingBusiness') {
            $graph[] = $this->filter([
                '@type' => 'LodgingBusiness',
                '@id' => $home.'#lodging',
                'name' => $brand['name'],
                'description' => $meta['description'] ?: $brand['description'],
                'url' => $url,
                'image' => $image,
                'telephone' => $contact['phone'],
                'email' => $contact['email'],
                'address' => $this->address(),
                'geo' => [
                    '@type' => 'GeoCoordinates',
                    'latitude' => (float) $contact['map_lat'],
                    'longitude' => (float) $contact['map_lng'],
                ],
                'numberOfRooms' => 3,
                'petsAllowed' => false,
                'amenityFeature' => array_map(fn ($a) => [
                    '@type' => 'LocationFeatureSpecification',
                    'name' => $a,
                    'value' => true,
                ], array_slice(config('site.amenities', []), 0, 8)),
            ]);
        }

        if ($pageKey === 'faq' && ($faqs = config('site.faqs', []))) {
            $graph[] = [
                '@type' => 'FAQPage',
                '@id' => $url.'#faq',
                'mainEntity' => array_map(fn ($f) => [
                    '@type' => 'Question',
                    'name' => $f['q'],
                    'acceptedAnswer' => ['@type' => 'Answer', 'text' => $f['a']],
                ], $faqs),
            ];
        }

        if ($pageKey !== 'home') {
            $graph[] = [
                '@type' => 'BreadcrumbList',
                '@id' => $url.'#breadcrumb',
                'itemListElement' => [
                    ['@type' => 'ListItem', 'position' => 1, 'name' => 'Home', 'item' => $home],
                    ['@type' => 'ListItem', 'position' => 2, 'name' => $meta['label'], 'item' => $url],
                ],
            ];
        }

        return ['@context' => 'https://schema.org', '@graph' => $graph];
    }

    /**
     * Resolve a safe WebPage subtype for the page node. Types such as
     * LodgingBusiness, FAQPage or Place describe *entities*, not the page
     * itself, and get their own dedicated nodes below.
     */
    protected function pageType(?string $schemaType): string
    {
        $subtypes = ['WebPage', 'AboutPage', 'ContactPage', 'CollectionPage', 'ProfilePage', 'SearchResultsPage'];

        return in_array($schemaType, $subtypes, true) ? $schemaType : 'WebPage';
    }

    /**
     * @return array<string, mixed>
     */
    protected function address(): array
    {
        $contact = config('site.contact');

        return $this->filter([
            '@type' => 'PostalAddress',
            'streetAddress' => $contact['address'],
            'addressLocality' => $contact['city'],
            'addressCountry' => 'TZ',
        ]);
    }

    /**
     * Drop null values so the emitted JSON-LD stays clean.
     *
     * @param  array<string, mixed>  $data
     * @return array<string, mixed>
     */
    protected function filter(array $data): array
    {
        return array_filter($data, fn ($value) => ! is_null($value));
    }
}
