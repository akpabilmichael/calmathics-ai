<?php

return [

    /*
    |--------------------------------------------------------------------------
    | CalMathics search metadata
    |--------------------------------------------------------------------------
    |
    | Defaults used by the <x-seo> component. Pages may override the title,
    | description, image and keywords, but the keywords below are always
    | included so the core CalMathics topics stay associated with the site.
    |
    */

    'site_name' => 'CalMathics',

    'default_title' => 'CalMathics — Master the Scientific Calculator for WASSCE',

    'default_description' => 'CalMathics helps Ghanaian Senior High School students master the Casio 991ES Plus scientific calculator for WASSCE with an AI maths tutor, interactive calculator games, a curriculum-aligned toolkit and free Peer Learning.',

    'keywords' => [
        'CalMathics',
        'WASSCE Mathematics',
        'WASSCE scientific calculator',
        'Casio 991ES Plus',
        '991ES Plus tutorial',
        'scientific calculator Ghana',
        'Ghana SHS mathematics',
        'GES curriculum',
        'CalMathics AI',
        'maths AI tutor Ghana',
        'WASSCE quiz games',
        'calculator games',
        'Peer Learning Ghana',
        'CalMathics toolkit',
        'TiME teacher workshop',
    ],

    'locale' => 'en_GH',

    'image' => 'calmathics-toolkit-exterior.png',

    'image_alt' => 'CalMathics toolkit and the Casio 991ES Plus scientific calculator',

    'contact_email' => 'info@calmathics.com',

    'same_as' => [
        // Add official social profile URLs here as they become available.
    ],

    /*
    |--------------------------------------------------------------------------
    | Search Console verification
    |--------------------------------------------------------------------------
    |
    | Paste the verification tokens from Google Search Console and Bing
    | Webmaster Tools into the matching environment variables.
    |
    */

    'google_verification' => env('GOOGLE_SITE_VERIFICATION'),

    'bing_verification' => env('BING_SITE_VERIFICATION'),

];
