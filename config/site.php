<?php

/*
|--------------------------------------------------------------------------
| Kili Luxe Villa — site content
|--------------------------------------------------------------------------
| Central place for brand, contact and marketing content so the same data
| is reused across the Blade views, the booking form and the footer.
*/

return [

    /*
    | The management portal is served from its own subdomain. Its root
    | redirects into the management system. The public site answers on any
    | host, so existing www / IP / local access keeps working.
    */
    'domains' => [
        'office' => env('OFFICE_DOMAIN', 'office.kililuxevilla.co.tz'),
    ],

    'brand' => [
        'name' => 'Kili Luxe Villa',
        'short' => 'Kili Luxe',
        'tagline' => 'A 3-bedroom private-pool luxury villa in Moshi',
        'description' => 'Kili Luxe Villa is a fully air-conditioned 3-bedroom luxury villa with a private swimming pool, a modern kitchen and a dining area — your private home-away-from-home at Ng’ambo, Lombeta Street.',
    ],

    // Replace these placeholders with the real contact details before launch.
    'contact' => [
        'phone' => '+255 700 000 000',
        'phone_link' => '+255700000000',
        'whatsapp' => '255700000000',
        'whatsapp_text' => 'Hello Kili Luxe Villa, I would like to enquire about booking the villa.',
        'email' => 'stay@kililuxevilla.com',
        'address' => 'Ng’ambo – Lombeta Street',
        'city' => 'Moshi, Kilimanjaro',
        'country' => 'Tanzania',
        'map_lat' => '-3.334883',
        'map_lng' => '37.340381',
    ],

    'social' => [
        'instagram' => 'https://instagram.com',
        'facebook' => 'https://facebook.com',
        'tiktok' => 'https://tiktok.com',
    ],

    // Top announcement bar (marquee, pauses on hover).
    'announcements' => [
        'Private heated-ready swimming pool — exclusively yours',
        'Full air conditioning in every room',
        'Find us via the Ng’ambo – Lombeta Street roadside sign',
        'Book directly on WhatsApp for the best rates — no booking fees',
        'Sleeps up to 6 guests in 3 luxury bedrooms',
    ],

    'stats' => [
        ['value' => '3', 'label' => 'Luxury bedrooms'],
        ['value' => '6', 'label' => 'Guests'],
        ['value' => '3', 'label' => 'Bathrooms'],
        ['value' => '24/7', 'label' => 'Guest support'],
    ],

    // "Discover" grid — the villa's headline experiences.
    'discover' => [
        ['key' => 'pool', 'title' => 'Private Pool', 'text' => 'Cool off any time in your own sparkling swimming pool.', 'icon' => 'pool'],
        ['key' => 'rooms', 'title' => '3 Bedrooms', 'text' => 'Spacious air-conditioned rooms with premium linen.', 'icon' => 'bed'],
        ['key' => 'kitchen', 'title' => 'Kitchen & Dining', 'text' => 'A fully equipped kitchen with a generous dining area.', 'icon' => 'kitchen'],
        ['key' => 'ac', 'title' => 'Full A/C', 'text' => 'Comfortable cooling in every bedroom and living space.', 'icon' => 'snow'],
        ['key' => 'wifi', 'title' => 'Fast Wi-Fi', 'text' => 'High-speed internet for work, streaming and sharing.', 'icon' => 'wifi'],
        ['key' => 'parking', 'title' => 'Free Parking', 'text' => 'Secure on-site parking behind a gated compound.', 'icon' => 'car'],
        ['key' => 'garden', 'title' => 'Garden Lounge', 'text' => 'Relax in the tropical garden and outdoor seating.', 'icon' => 'leaf'],
        ['key' => 'service', 'title' => 'Daily Housekeeping', 'text' => 'Fresh towels, cleaning and warm Tanzanian hospitality.', 'icon' => 'sparkle'],
    ],

    // Popular escapes / packages (slider) — mirrored from the reference slider.
    'escapes' => [
        [
            'title' => 'Villa-Only Stay',
            'eyebrow' => 'Most popular',
            'price' => 'from $180 / night',
            'route' => 'Whole villa · up to 6 guests',
            'text' => 'The entire villa with private pool, kitchen and dining — perfect for families and friends.',
            'prompt' => 'Luxury white villa with private swimming pool at golden hour, tropical garden, tropical plants, high-end architectural photography',
            'image' => 'https://images.unsplash.com/photo-1613490493576-7fde63acd811?w=900&q=80&auto=format&fit=crop',
        ],
        [
            'title' => 'Ndoro Falls & Town Day',
            'eyebrow' => 'Kilimanjaro',
            'price' => 'from $120 / night',
            'route' => 'Add-on · guided day trip',
            'text' => 'Explore Moshi’s coffee farms, markets and the Ndoro waterfalls with a private guide.',
            'prompt' => 'Lush green coffee plantation near Moshi Tanzania with Mount Kilimanjaro in the background, sunny day, travel photography',
            'image' => 'https://images.unsplash.com/photo-1476514525535-07fb3b4ae5f1?w=900&q=80&auto=format&fit=crop',
        ],
        [
            'title' => 'Kilimanjaro View Weekend',
            'eyebrow' => 'Bestseller',
            'price' => 'from $210 / night',
            'route' => 'Villa + sunrise excursion',
            'text' => 'Wake to Kilimanjaro views and enjoy a guided sunrise viewpoint excursion.',
            'prompt' => 'Snow-capped Mount Kilimanjaro peak towering over green plains at sunrise, dramatic clouds, cinematic landscape photograph',
            'image' => 'https://images.unsplash.com/photo-1506905925346-21bda4d32df4?w=900&q=80&auto=format&fit=crop',
        ],
        [
            'title' => 'Honeymoon Escape',
            'eyebrow' => 'For couples',
            'price' => 'from $195 / night',
            'route' => 'Romantic package for two',
            'text' => 'A romantic stay with poolside dinner, flower setup and late checkout.',
            'prompt' => 'Romantic candlelit dinner table beside a private villa swimming pool at night, rose petals, warm string lights, luxury photography',
            'image' => 'https://images.unsplash.com/photo-1571003123894-1f0594d2b5d9?w=900&q=80&auto=format&fit=crop',
        ],
        [
            'title' => 'Family Pool Week',
            'eyebrow' => 'Family friendly',
            'price' => 'from $200 / night',
            'route' => 'Whole villa · 7 nights',
            'text' => 'A full week of pool days, board games and space for the whole family.',
            'prompt' => 'Family enjoying a private villa swimming pool on a sunny day, tropical garden, joyful lifestyle photography',
            'image' => 'https://images.unsplash.com/photo-1520250497591-112f2f40a3f4?w=900&q=80&auto=format&fit=crop',
        ],
        [
            'title' => 'Safari Stopover',
            'eyebrow' => 'Arusha gateway',
            'price' => 'from $185 / night',
            'route' => '1–2 nights · en route',
            'text' => 'Rest in luxury before or after your northern-circuit safari adventure.',
            'prompt' => 'Safari jeep with tourists watching elephants on green savanna in Tanzania, golden light, travel photography',
            'image' => 'https://images.unsplash.com/photo-1516426122078-c23e76319801?w=900&q=80&auto=format&fit=crop',
        ],
    ],

    // The 3 bedrooms.
    'rooms' => [
        [
            'key' => 'master',
            'name' => 'Kilimanjaro Master Suite',
            'guests' => '2 guests',
            'bed' => '1 king bed',
            'size' => 'En-suite bathroom',
            'text' => 'The spacious master suite opens onto the pool terrace and features a king bed, air conditioning, a private en-suite bathroom and blackout curtains for deep rest.',
            'features' => ['King bed', 'En-suite bathroom', 'Air conditioning', 'Pool terrace access', 'Smart TV'],
            'prompt' => 'Luxurious master bedroom interior with a king size bed, neutral cream tones, air conditioning, sliding doors to a pool terrace, boutique hotel photography',
        ],
        [
            'key' => 'garden',
            'name' => 'Garden Double Room',
            'guests' => '2 guests',
            'bed' => '1 queen bed',
            'size' => 'Garden view',
            'text' => 'A calm, light-filled room overlooking the tropical garden with a queen bed, air conditioning, generous storage and a workspace corner.',
            'features' => ['Queen bed', 'Garden view', 'Air conditioning', 'Work desk', 'Blackout curtains'],
            'prompt' => 'Bright modern bedroom with a queen bed and garden view windows, tropical plants outside, minimalist luxury interior photography',
        ],
        [
            'key' => 'family',
            'name' => 'Family Room',
            'guests' => '2 adults + 1 child',
            'bed' => '1 double + 1 single',
            'size' => 'Ideal for families',
            'text' => 'Perfect for families, this room pairs a double bed with a single bed, full air conditioning and easy access to the shared bathroom and living areas.',
            'features' => ['Double + single bed', 'Air conditioning', 'Family friendly', 'Extra storage', 'Reading nook'],
            'prompt' => 'Family bedroom with double bed and single bed, warm neutral decor, soft lighting, air conditioner, upscale interior photography',
        ],
    ],

    // "Why choose" features (mirrors the reference feature list).
    'why' => [
        ['title' => 'A private villa, not a hotel', 'text' => 'The whole house, the pool and the garden are exclusively yours for the length of your stay.'],
        ['title' => 'Perfectly located in Moshi', 'text' => 'Minutes from town, restaurants and Kilimanjaro views — easy to find on Lombeta Street.'],
        ['title' => 'Fully air conditioned', 'text' => 'Every bedroom and living area is air conditioned for cool, comfortable nights.'],
        ['title' => 'Self-catering freedom', 'text' => 'A fully equipped kitchen and dining area let you cook, dine and entertain your way.'],
        ['title' => 'Direct, personal service', 'text' => 'Message on WhatsApp and speak directly with your host — no call centres, no middlemen.'],
    ],

    // Testimonials (sample content — replace with real guest reviews).
    'testimonials' => [
        ['name' => 'Amina & Family', 'source' => 'WhatsApp guest', 'rating' => 5, 'text' => 'The villa was spotless and the private pool was the highlight for the kids. Full air conditioning made the Moshi afternoons so comfortable. Booking on WhatsApp was effortless.'],
        ['name' => 'James K.', 'source' => 'Repeat guest', 'rating' => 5, 'text' => 'I stayed for a week on business. Fast Wi-Fi, a proper kitchen and a quiet gated compound. Far better value than a hotel — I will be back.'],
        ['name' => 'Sofia & Marco', 'source' => 'Honeymoon stay', 'rating' => 5, 'text' => 'A beautiful, private villa with everything we needed. The poolside evenings and the Kilimanjaro view in the morning made our honeymoon unforgettable.'],
        ['name' => 'The Oberoi Group', 'source' => 'Group of friends', 'rating' => 5, 'text' => 'Three comfortable bedrooms and a lovely dining area. We cooked every night and spent the days by the pool. Highly recommended for groups.'],
        ['name' => 'Neema M.', 'source' => 'Weekend stay', 'rating' => 5, 'text' => 'Clean, modern and secure. The host replied within minutes on WhatsApp and even helped organise a taxi from the airport. Wonderful hospitality.'],
    ],

    // Amenities list (full).
    'amenities' => [
        'Private swimming pool',
        'Full air conditioning',
        'Fully equipped kitchen',
        'Indoor dining area',
        'High-speed Wi-Fi',
        'Smart TV & streaming',
        'Free secure parking',
        'Hot water showers',
        'Daily housekeeping',
        'Tropical garden & terrace',
        'Gated 24/7 security',
        'Outdoor lounge & BBQ',
        'Fresh linen & towels',
        'Airport transfer on request',
        'Family & child friendly',
        'Work-from-villa desk',
    ],

    // Gallery images (prompt + size used to build the image URL).
    'gallery' => [
        ['prompt' => 'Luxury villa exterior with private swimming pool at dusk, warm interior lights, palm trees, architectural photography', 'size' => 'landscape_4_3', 'caption' => 'The villa & pool'],
        ['prompt' => 'Sparkling clean private swimming pool with sun loungers and tropical garden, bright sunny day, luxury resort photography', 'size' => 'landscape_4_3', 'caption' => 'Private pool'],
        ['prompt' => 'Elegant open-plan living room with modern sofa, neutral tones and large windows, air conditioned luxury villa interior', 'size' => 'landscape_4_3', 'caption' => 'Living room'],
        ['prompt' => 'Modern fully equipped kitchen with island counter and dining table, warm wood and white finishes, luxury interior photography', 'size' => 'landscape_4_3', 'caption' => 'Kitchen & dining'],
        ['prompt' => 'Luxurious master bedroom with king bed, soft cream linens and air conditioning, boutique villa interior photography', 'size' => 'landscape_4_3', 'caption' => 'Master suite'],
        ['prompt' => 'Contemporary bathroom with walk-in rain shower, large mirror and warm stone tiles, upscale hotel photography', 'size' => 'landscape_4_3', 'caption' => 'Bathroom'],
        ['prompt' => 'Tropical garden with outdoor lounge seating and lanterns at twilight, luxury villa grounds', 'size' => 'landscape_4_3', 'caption' => 'Garden lounge'],
        ['prompt' => 'Dining area set for six guests with elegant table setting and warm pendant lighting, luxury villa interior', 'size' => 'landscape_4_3', 'caption' => 'Dining area'],
        ['prompt' => 'Evening poolside lounging area with string lights and comfortable seating, private villa at night, luxury travel photography', 'size' => 'landscape_4_3', 'caption' => 'Evenings by the pool'],
    ],

    'faqs' => [
        ['q' => 'Where exactly is Kili Luxe Villa located?', 'a' => 'We are at Ng’ambo – Lombeta Street. Follow our roadside directional sign when you arrive in the area — and message us on WhatsApp if you would like us to guide you in.'],
        ['q' => 'How do I check availability and book?', 'a' => 'Send us a WhatsApp message or give us a call, or complete the booking request form. We reply quickly with availability, rates and a simple confirmation.'],
        ['q' => 'Can the whole villa be rented privately?', 'a' => 'Yes. Kili Luxe Villa is rented as a whole: 3 bedrooms, the private swimming pool, kitchen, dining area and garden are exclusively yours for your stay.'],
        ['q' => 'How many guests can stay?', 'a' => 'The villa comfortably sleeps up to 6 guests across 3 bedrooms, with additional children able to share the family room.'],
        ['q' => 'Is the villa air conditioned?', 'a' => 'Yes. Every bedroom and living space has full air conditioning for cool, comfortable comfort whatever the Moshi weather.'],
        ['q' => 'Is there a kitchen I can cook in?', 'a' => 'Absolutely. A fully equipped kitchen with cookware, crockery and appliances sits beside a generous indoor dining area.'],
        ['q' => 'Is parking available?', 'a' => 'Yes — free, secure on-site parking is available behind a gated compound.'],
        ['q' => 'Do you offer airport transfers or excursions?', 'a' => 'We can arrange airport transfers, town tours, coffee farm visits and Kilimanjaro-view excursions on request — just ask when you book.'],
        ['q' => 'What are the check-in and check-out times?', 'a' => 'Standard check-in is from 14:00 and check-out is by 11:00. Flexible times can usually be arranged on request.'],
        ['q' => 'Is the villa good for families?', 'a' => 'Yes, families love the private pool, the space and the family bedroom. Little ones should always be supervised around the pool.'],
    ],

    'nav' => [
        ['label' => 'Home', 'route' => 'home'],
        [
            'label' => 'The Villa',
            'route' => 'villa',
            'feature' => [
                'image' => 'https://coresg-normal.trae.ai/api/ide/v1/text_to_image?prompt=luxury%20private%20villa%20with%20swimming%20pool%20at%20dusk%2C%20modern%20architecture%2C%20sun%20loungers%2C%20tropical%20garden%2C%20warm%20lighting&image_size=landscape_4_3',
                'title' => 'Private pool villa in Moshi',
                'text' => '3 air-conditioned bedrooms, a full kitchen and dining area, and your own swimming pool — all yours.',
            ],
            'children' => [
                ['label' => 'About the villa', 'route' => 'villa', 'desc' => 'The full story & layout'],
                ['label' => 'Bedrooms', 'route' => 'rooms', 'desc' => '3 comfortable bedrooms'],
                ['label' => 'Amenities', 'route' => 'villa', 'hash' => '#amenities', 'desc' => 'Pool, AC, Wi-Fi & more'],
                ['label' => 'Gallery', 'route' => 'gallery', 'desc' => 'Photos of the villa'],
            ],
        ],
        ['label' => 'Rooms', 'route' => 'rooms'],
        ['label' => 'Gallery', 'route' => 'gallery'],
        ['label' => 'Location', 'route' => 'location'],
        ['label' => 'FAQ', 'route' => 'faq'],
        ['label' => 'Contact', 'route' => 'contact'],
    ],
];
