<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Contradiction rules
    |--------------------------------------------------------------------------
    |
    | If both sides of a rule are answered, the engine asks for clarification
    | instead of silently accepting the conflict.
    |
    */

    'contradictions' => [
        [
            'when_key' => 'has-website',
            'when_value' => 'no',
            'conflicts_key' => 'website-quality',
            'conflicts_values' => ['working', 'strong'],
            'prompt' => 'You said you do not have a website, then described a working site. Which is accurate?',
        ],
    ],

    'confidence' => [
        'base' => 62,
        'per_answered_question' => 3,
        'uncertain_penalty' => 8,
        'skipped_penalty' => 2,
        'complete_bonus' => 8,
        'min' => 15,
        'max' => 96,
    ],

];
