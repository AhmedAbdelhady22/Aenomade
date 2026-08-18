<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Public analytics
    |--------------------------------------------------------------------------
    |
    | Measurement IDs come from the environment. Never hardcode private IDs.
    | Events are allow-listed below and wired from public pages and forms.
    |
    */

    'ga4_measurement_id' => env('GA4_MEASUREMENT_ID'),

    'meta_pixel_id' => env('META_PIXEL_ID'),

    'events' => [
        'cta_clicked',
        'audit_started',
        'audit_question_answered',
        'audit_completed',
        'plan_started',
        'plan_completed',
        'service_viewed',
        'case_study_viewed',
        'contact_started',
        'contact_submitted',
    ],

];
