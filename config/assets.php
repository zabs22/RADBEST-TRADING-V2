<?php

/*
| Stylesheets, in cascade order. '*' = every page, otherwise the page keys from config/pages.php.
| The order is the order of the original radbest.css, so the cascade is unchanged.
*/
return [
    'css' => [
        'css/global/tokens.css' => '*',
        'css/global/base.css' => '*',
        'css/components/buttons.css' => '*',
        'css/components/header.css' => '*',
        'css/global/media.css' => '*',
        'css/sections/hero-showcase.css' => '*',
        'css/sections/business-lines.css' => ['home', 'office-furniture', 'carpet-tiles', 'fsl-lighting', 'silicone-sealant', 'facade-systems', 'window-blinds'],
        'css/sections/spaces.css' => ['home'],
        'css/sections/why-stats.css' => ['home'],
        'css/sections/gallery.css' => ['home'],
        'css/sections/reviews.css' => ['home'],
        'css/sections/process.css' => ['home', 'office-furniture', 'carpet-tiles', 'fsl-lighting', 'silicone-sealant', 'facade-systems', 'window-blinds'],
        'css/sections/contact-quote.css' => '*',
        'css/components/footer.css' => '*',
        'css/components/contact-dock.css' => '*',
        'css/pages/line-pages.css' => ['404', 'office-furniture', 'carpet-tiles', 'fsl-lighting', 'silicone-sealant', 'facade-systems', 'window-blinds', 'request-quote'],
        'css/global/motion.css' => '*',
        'css/pages/fsl-lighting.css' => '*',
        'css/pages/line-extras.css' => '*',
        'css/pages/product-hero.css' => ['office-furniture', 'carpet-tiles', 'fsl-lighting', 'silicone-sealant', 'facade-systems', 'window-blinds'],
        'css/sections/spaces-mobile.css' => ['home'],
        'css/sections/new-arrivals.css' => ['home'],
        'css/pages/office-furniture.css' => ['office-furniture'],
    ],

    /*
    | Scripts, in execution order (all deferred). global/core.js must come first: it publishes the
    | shared helpers as window.RadBest. Page scripts are self-guarding, so a page that lists one
    | where it is not needed would still work.
    */
    'js' => [
        'js/global/core.js' => '*',
        'js/global/navigation.js' => '*',
        'js/global/search.js' => '*',
        'js/components/animations.js' => '*',
        'js/components/stage-3d.js' => '*',
        'js/components/slider.js' => '*',
        'js/pages/line-pages.js' => '*',
        'js/pages/home.js' => ['home'],
        'js/pages/request-quote.js' => ['request-quote'],
        'js/pages/carpet-tiles.js' => ['carpet-tiles'],
        'js/pages/silicone-sealant.js' => ['silicone-sealant'],
    ],
];
