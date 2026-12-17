<?php

/*
| Per-page <head> data, body hook and the WhatsApp / e-mail text used by the
| contact dock. The page markup lives in resources/views/pages/<key>.blade.php.
*/
return [
    'home' => [
        'title' => 'RAD Best Trading | Office Furniture, Lighting & Fit-Out Supplier in Addis Ababa',
        'description' => 'B2B supplier of office furniture, FSL lighting, window blinds, carpet tiles, WACKER sealants and aluminium & glass façade systems for offices, banks, hotels, schools, developers and contractors in Addis Ababa.',
        'body' => 'home',
        'main_class' => null,
        'wa_text' => 'Hello RAD Best, I have an enquiry.',
        'mail_subject' => 'Enquiry from the website',
        'preload' => [
            'href' => 'images/web/section-benefit-800.jpg',
            'srcset' => 'images/web/section-benefit-800.jpg 800w, images/web/section-benefit.jpg 1081w',
            'sizes' => '(min-width: 1000px) 32vw, 70vw',
        ],
        'key' => 'home',
    ],
    'office-furniture' => [
        'title' => 'Office Furniture Supplier in Addis Ababa | RAD Best Trading',
        'description' => 'Executive desks, office chairs, workstations, conference tables, commercial seating and custom fit-out furniture for offices, banks, hotels and schools in Addis Ababa.',
        'body' => 'office',
        'main_class' => null,
        'wa_text' => 'Hello RAD Best, I\'d like a quote for office furniture.',
        'mail_subject' => 'Enquiry: Office Furniture',
        'preload' => [
            'href' => 'images/web/office-1-800.jpg',
            'srcset' => 'images/web/office-1-800.jpg 800w, images/web/office-1.jpg 1600w',
            'sizes' => '(min-width: 1000px) 46vw, 92vw',
        ],
        'key' => 'office-furniture',
    ],
    'carpet-tiles' => [
        'title' => 'Nylon Carpet Tiles 500 × 500 mm in Addis Ababa | RAD Best Trading',
        'description' => '100% nylon modular carpet tiles, 500 × 500 mm, with waterproof PVC backing. Nine colourways and four laying patterns for offices, boardrooms and hospitality spaces in Addis Ababa.',
        'body' => 'carpet',
        'main_class' => 'pg-carpet',
        'wa_text' => 'Hello RAD Best, I\'d like a quote for carpet tiles.',
        'mail_subject' => 'Enquiry: Carpet Tiles',
        'preload' => [
            'href' => 'images/web/carpet-2.jpg',
            'srcset' => null,
            'sizes' => null,
        ],
        'key' => 'carpet-tiles',
    ],
    'fsl-lighting' => [
        'title' => 'FSL Lighting, Exclusive Importer in Ethiopia | RAD Best Trading',
        'description' => 'RAD Best Trading is the exclusive importer and distributor of FSL (Foshan Electrical and Lighting): spot, panel, linear, track, flood, exit, emergency and magnetic lighting in Addis Ababa.',
        'body' => 'fsl',
        'main_class' => 'fsl',
        'wa_text' => 'Hello RAD Best, I\'d like a quote for FSL lighting.',
        'mail_subject' => 'Enquiry: FSL Lighting',
        'preload' => [
            'href' => 'images/web/spot-1.jpg',
            'srcset' => 'images/web/spot-1.jpg 900w',
            'sizes' => '(min-width: 1000px) 46vw, 92vw',
        ],
        'key' => 'fsl-lighting',
    ],
    'silicone-sealant' => [
        'title' => 'WACKER® Sealants, Official Distributor in Ethiopia | RAD Best Trading',
        'description' => 'Official exclusive distributor of WACKER® sealants in Ethiopia: GP general purpose, GP+ sanitary, WN weatherseal, 405 façade, 465 fire retardant, SG79 structural glazing and specialty grades.',
        'body' => 'sealant',
        'main_class' => 'pg-wacker',
        'wa_text' => 'Hello RAD Best, I\'d like a quote for WACKER sealants.',
        'mail_subject' => 'Enquiry: WACKER Sealant',
        'preload' => [
            'href' => 'images/web/wk-lineup-800.jpg',
            'srcset' => 'images/web/wk-lineup-800.jpg 800w, images/web/wk-lineup.jpg 1000w',
            'sizes' => '(min-width: 1000px) 46vw, 92vw',
        ],
        'key' => 'silicone-sealant',
    ],
    'facade-systems' => [
        'title' => 'Aluminium & Glass Façade Systems in Addis Ababa | RAD Best Trading',
        'description' => 'Architectural façade solutions in aluminium and glass: curtain walls, windows and doors, cladding, shopfronts and glass partitions for commercial buildings in Addis Ababa.',
        'body' => 'facade',
        'main_class' => 'pg-facade',
        'wa_text' => 'Hello RAD Best, I\'d like to discuss a façade project.',
        'mail_subject' => 'Enquiry: Façade Systems',
        'preload' => [
            'href' => 'images/web/facade-1.jpg',
            'srcset' => null,
            'sizes' => null,
        ],
        'key' => 'facade-systems',
    ],
    'window-blinds' => [
        'title' => 'Window Blinds Supplier in Addis Ababa | RAD Best Trading',
        'description' => 'Roller, zebra, venetian, vertical, roman and blackout blinds for offices, meeting rooms, hotels and schools in Addis Ababa.',
        'body' => 'blinds',
        'main_class' => null,
        'wa_text' => 'Hello RAD Best, I\'d like a quote for window blinds.',
        'mail_subject' => 'Enquiry: Window Blinds',
        'preload' => [
            'href' => 'images/web/blinds-blackout-1-800.jpg',
            'srcset' => 'images/web/blinds-blackout-1-800.jpg 800w, images/web/blinds-blackout-1.jpg 995w',
            'sizes' => '(min-width: 1000px) 46vw, 92vw',
        ],
        'key' => 'window-blinds',
    ],
    'request-quote' => [
        'title' => 'Contact Us | RAD Best Trading, Addis Ababa',
        'description' => 'Contact RAD Best Trading about office furniture, FSL lighting, window blinds, carpet tiles, WACKER sealants or aluminium & glass façade systems in Addis Ababa.',
        'body' => 'quote',
        'main_class' => null,
        'wa_text' => 'Hello RAD Best, I\'d like a quotation.',
        'mail_subject' => 'Enquiry from the website',
        'key' => 'request-quote',
    ],
];
