<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Growth Audit scoring
    |--------------------------------------------------------------------------
    |
    | Default category weights must sum to 100. Industry profiles may override
    | weights later. Scoring is deterministic — never random.
    |
    */

    'labels' => [
        ['max' => 39, 'value' => 'needs_attention'],
        ['max' => 69, 'value' => 'growth_opportunity'],
        ['max' => 84, 'value' => 'strong_foundation'],
        ['max' => 100, 'value' => 'growth_ready'],
    ],

    'categories' => [
        'digital-foundation' => ['weight' => 20.00, 'name' => 'Digital Foundation'],
        'discoverability' => ['weight' => 15.00, 'name' => 'Discoverability'],
        'brand-trust' => ['weight' => 15.00, 'name' => 'Brand & Trust'],
        'acquisition' => ['weight' => 20.00, 'name' => 'Acquisition'],
        'conversion' => ['weight' => 20.00, 'name' => 'Conversion'],
        'retention-optimization' => ['weight' => 10.00, 'name' => 'Retention & Optimization'],
    ],

];
