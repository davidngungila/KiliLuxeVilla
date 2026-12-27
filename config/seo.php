<?php

/*
|--------------------------------------------------------------------------
| SEO defaults — one entry per public page
|--------------------------------------------------------------------------
| Seed/fallback values. The admin panel (seo_meta table) overrides these at
| runtime. `route` maps a page to its named route so the canonical URL and
| slug can be generated automatically.
*/

return [

    'default_robots' => 'index,follow',

    // Open Graph / Twitter defaults for the shared sharing image.
    'og_locale' => 'en_US',
    'og_image' => [
        'width' => 1200,
        'height' => 630,
    ],

    // @handle used for the twitter:site tag. Set to null to omit it.
    'twitter_site' => '@kililuxevilla',

    'pages' => [

        'home' => [
            'label' => 'Home',
            'route' => 'home',
            'title' => 'Kili Luxe Villa – Luxury Private Pool Villa in Tanzania',
            'description' => 'Stay at Kili Luxe Villa — a fully air-conditioned 3-bedroom luxury villa with a private swimming pool at Ng’ambo, Moshi. Book direct on WhatsApp.',
            'focus_keyword' => 'luxury villa Tanzania',
            'secondary_keywords' => ['private pool villa Tanzania', 'luxury villa accommodation Tanzania', 'three bedroom villa Tanzania'],
            'schema_type' => 'LodgingBusiness',
        ],

        'villa' => [
            'label' => 'The Villa / About',
            'route' => 'villa',
            'title' => 'About Kili Luxe Villa – Luxury Accommodation',
            'description' => 'Discover Kili Luxe Villa: 3 air-conditioned bedrooms, a modern kitchen and dining area, and a private swimming pool — your luxury home in Moshi, Tanzania.',
            'focus_keyword' => 'luxury villa accommodation Tanzania',
            'secondary_keywords' => ['three bedroom villa Tanzania', 'luxury villa rental Tanzania'],
            'schema_type' => 'LodgingBusiness',
        ],

        'rooms' => [
            'label' => 'Rooms',
            'route' => 'rooms',
            'title' => 'Explore Our 3-Bedroom Luxury Villa',
            'description' => 'Tour the three bedrooms of Kili Luxe Villa — spacious, fully air-conditioned rooms sleeping up to six guests, with pool and garden views.',
            'focus_keyword' => 'three bedroom villa Tanzania',
            'secondary_keywords' => ['luxury villa Tanzania', 'family holiday villa Tanzania'],
            'schema_type' => 'LodgingBusiness',
        ],

        'gallery' => [
            'label' => 'Gallery',
            'route' => 'gallery',
            'title' => 'Kili Luxe Villa Photo Gallery',
            'description' => 'See our photo gallery: the private swimming pool, luxury bedrooms, kitchen, dining area and tropical garden at Kili Luxe Villa in Moshi.',
            'focus_keyword' => 'private villa with swimming pool',
            'secondary_keywords' => ['luxury villa Tanzania', 'villa near Kilimanjaro'],
            'schema_type' => 'ImageGallery',
        ],

        'location' => [
            'label' => 'Location',
            'route' => 'location',
            'title' => 'Find Kili Luxe Villa – Ng’ambo, Tanzania',
            'description' => 'Kili Luxe Villa is on Lombeta Street, Ng’ambo — minutes from Moshi town and Mount Kilimanjaro. See the map, directions and travel tips.',
            'focus_keyword' => 'villa near Kilimanjaro',
            'secondary_keywords' => ['luxury accommodation Ng’ambo', 'private villa Tanzania'],
            'schema_type' => 'Place',
        ],

        'faq' => [
            'label' => 'FAQ',
            'route' => 'faq',
            'title' => 'Kili Luxe Villa FAQs – Booking, Check-in & Amenities',
            'description' => 'Answers to common questions about booking, check-in, the private pool, air conditioning, capacity and payments at Kili Luxe Villa.',
            'focus_keyword' => 'luxury villa Tanzania',
            'secondary_keywords' => ['book luxury villa Tanzania'],
            'schema_type' => 'FAQPage',
        ],

        'booking' => [
            'label' => 'Booking',
            'route' => 'booking',
            'title' => 'Book Your Luxury Villa Stay',
            'description' => 'Check availability and book your stay at Kili Luxe Villa — a private pool villa in Moshi, Tanzania. Fast confirmation on WhatsApp.',
            'focus_keyword' => 'book luxury villa Tanzania',
            'secondary_keywords' => ['luxury villa rental Tanzania', 'private villa with swimming pool'],
            'schema_type' => 'LodgingBusiness',
        ],

        'contact' => [
            'label' => 'Contact',
            'route' => 'contact',
            'title' => 'Contact Kili Luxe Villa',
            'description' => 'Get in touch with Kili Luxe Villa by phone, WhatsApp or email. We reply quickly to help you plan your luxury villa stay in Moshi, Tanzania.',
            'focus_keyword' => 'luxury villa Tanzania',
            'secondary_keywords' => ['luxury accommodation Ng’ambo'],
            'schema_type' => 'ContactPage',
        ],

    ],
];
