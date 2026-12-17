<?php

/*
| Site-wide SEO settings. Per-page <title> and meta description stay in config/pages.php
| (one entry per route); everything else that search engines and social networks read
| (images, schema.org type, sitemap priority, list items) lives here.
|
| Canonical URLs are built from the route's own path on SEO_BASE_URL, so they are always
| the clean URL that returns 200, never a redirecting alias, and never include query strings.
*/
return [
    'base_url' => env('SEO_BASE_URL', 'https://www.radbesttrading.com'),
    'site_name' => 'RAD Best Trading',
    'locale' => 'en_US',
    'language' => 'en',
    'twitter_site' => env('SEO_TWITTER_SITE'), // e.g. "@radbest"; omitted when empty
    'default_image' => 'images/web/section-benefit.jpg',
    'default_image_alt' => 'Modern fitted-out office supplied by RAD Best Trading',
    'logo' => 'images/logo/logo@2x.png',

    'organization' => [
        'name' => 'RAD Best Trading',
        'description' => 'B2B supplier in Addis Ababa of office furniture, FSL lighting, window blinds, carpet tiles, WACKER sealants and aluminium & glass façade systems.',
        'street' => 'Garad Mall, Wello Sefer',
        'locality' => 'Addis Ababa',
        'country' => 'ET',
        'area_served' => 'Ethiopia',
    ],

    /*
    | Per-route extras. type: schema.org page type. items: ItemList entries [name, #anchor].
    | priority / changefreq feed /sitemap.xml.
    */
    'pages' => [
        'home' => [
            'type' => 'WebPage',
            'image' => 'images/web/section-benefit.jpg',
            'image_alt' => 'Modern fitted-out office supplied by RAD Best Trading',
            'priority' => '1.0',
            'changefreq' => 'weekly',
        ],
        'office-furniture' => [
            'type' => 'CollectionPage',
            'image' => 'images/web/office-1.jpg',
            'image_alt' => 'White executive desk with black chair in a modern office',
            'priority' => '0.9',
            'changefreq' => 'monthly',
            'items' => [
                ['Executive Office Chair', ''], ['Executive Desk', ''], ['Workstation Desk', ''], ['Conference Table', ''],
                ['Filing Cabinet', ''], ['Visitor Chair', ''], ['Reception Desk', ''], ['Waiting Area Sofa', ''],
                ['Restaurant Table Set', ''], ['Hotel Lounge Chair', ''],
            ],
        ],
        'fsl-lighting' => [
            'type' => 'CollectionPage',
            'image' => 'images/web/spot-1.jpg',
            'image_alt' => 'Recessed white FSL LED spotlight with adjustable gimbal',
            'priority' => '0.9',
            'changefreq' => 'monthly',
            'items' => [
                ['Spot Lights', '#type-spot'], ['Panel Lights', '#type-panel'], ['Linear Lights', '#type-linear'],
                ['Aluminium Profiles', '#type-profiles'], ['Track Lights', '#type-track'], ['Flood Lights', '#type-flood'],
                ['Exit Lights with Directional Arrows', '#type-exit'], ['Emergency Lights', '#type-emergency'], ['Magnetic Lights', '#type-magnetic'],
            ],
        ],
        'window-blinds' => [
            'type' => 'CollectionPage',
            'image' => 'images/web/blinds-blackout-1.jpg',
            'image_alt' => 'Grey blackout window blind in a bedroom',
            'priority' => '0.9',
            'changefreq' => 'monthly',
            'items' => [
                ['Roller Blinds', '#gallery'], ['Zebra Blinds', '#gallery'], ['Venetian Blinds', '#gallery'],
                ['Vertical Blinds', '#gallery'], ['Roman Blinds', '#gallery'], ['Blackout Blinds', '#gallery'],
            ],
        ],
        'carpet-tiles' => [
            'type' => 'CollectionPage',
            'image' => 'images/web/carpet-2.jpg',
            'image_alt' => 'Nylon modular carpet tiles laid in an office',
            'priority' => '0.8',
            'changefreq' => 'monthly',
        ],
        'silicone-sealant' => [
            'type' => 'CollectionPage',
            'image' => 'images/web/wk-lineup.jpg',
            'image_alt' => 'WACKER silicone sealant cartridges',
            'priority' => '0.9',
            'changefreq' => 'monthly',
            'items' => [
                ['General Purpose Sealants', '#cat-general'], ['Sanitary & Wet Area Sealants', '#cat-sanitary'],
                ['Paintable & Crack Repair Sealants', '#cat-paintable'], ['Glass & Glazing Sealants', '#cat-glazing'],
                ['Façade & Construction Sealants', '#cat-facade'], ['Fire Retardant Sealants', '#cat-fire'],
                ['Structural Glazing Sealants', '#cat-structural'], ['Food Contact Sealants', '#cat-food'],
                ['Aquarium Sealants', '#cat-aquarium'], ['Natural Stone Sealants', '#cat-stone'],
            ],
        ],
        'facade-systems' => [
            'type' => 'CollectionPage',
            'image' => 'images/web/facade-1.jpg',
            'image_alt' => 'Aluminium and glass façade on a commercial building',
            'priority' => '0.8',
            'changefreq' => 'monthly',
        ],
        'request-quote' => [
            'type' => 'ContactPage',
            'image' => 'images/web/section-benefit.jpg',
            'image_alt' => 'Modern fitted-out office supplied by RAD Best Trading',
            'priority' => '0.7',
            'changefreq' => 'yearly',
        ],
    ],
];
