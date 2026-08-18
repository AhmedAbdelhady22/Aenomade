<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Growth plan builder
    |--------------------------------------------------------------------------
    |
    | Plans are assembled from audit scores, selected services, and stage.
    | Pricing is never invented. If a package price is not available, the
    | plan states that a custom strategy is required.
    |
    */

    'timelines' => [
        '30_days' => '30 days',
        '60_days' => '60 days',
        '90_days' => '90 days',
        'ongoing' => 'Ongoing',
    ],

    'phase_copy' => [
        'foundation' => [
            'title' => 'Foundation',
            'description' => 'Establish the digital presence that can convert: site, brand, and tracking.',
        ],
        'acquisition' => [
            'title' => 'Acquisition',
            'description' => 'Make the business findable and attract demand that matches the offer.',
        ],
        'conversion' => [
            'title' => 'Conversion',
            'description' => 'Turn attention into inquiries and customers with clearer paths and proof.',
        ],
        'optimization' => [
            'title' => 'Optimization',
            'description' => 'Measure, retain, and improve the system instead of restarting from scratch.',
        ],
    ],

    'custom_strategy' => 'Your plan requires a custom strategy.',

];
