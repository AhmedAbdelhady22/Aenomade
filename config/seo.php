<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Public SEO defaults
    |--------------------------------------------------------------------------
    |
    | Page-level titles and descriptions can override these values. Canonical
    | URLs always use APP_URL as the base.
    |
    */

    'default_image' => env('SEO_DEFAULT_IMAGE'),

    'twitter_handle' => env('SEO_TWITTER_HANDLE'),

    'robots_disallow' => [
        '/admin',
        '/audit',
        '/plan',
        '/design-system',
    ],

];
