<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Business-need shortcuts
    |--------------------------------------------------------------------------
    |
    | Maps plain-language needs to service categories. Users should not need
    | marketing vocabulary to find a starting point.
    |
    */

    'options' => [
        [
            'key' => 'website',
            'label' => 'I need a website',
            'category' => 'build',
            'summary' => 'Start with a digital foundation that can convert.',
        ],
        [
            'key' => 'customers',
            'label' => 'I need more customers',
            'category' => 'attract',
            'summary' => 'Build a measurable way to get found.',
        ],
        [
            'key' => 'leads',
            'label' => 'I need more leads',
            'category' => 'convert',
            'summary' => 'Tighten the path from attention to inquiry.',
        ],
        [
            'key' => 'social',
            'label' => 'I need better social media',
            'category' => 'attract',
            'summary' => 'Make social work as acquisition, not noise.',
        ],
        [
            'key' => 'everything',
            'label' => 'I need everything',
            'category' => null,
            'summary' => 'The whole growth system: build, attract, convert, grow.',
        ],
    ],

];
