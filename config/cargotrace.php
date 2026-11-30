<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Delay Threshold Configuration
    |--------------------------------------------------------------------------
    | Configurable delay threshold in hours (e.g., 12, 18, 24 hours per group).
    */
    'delay_threshold_hours' => (int) env('CARGOTRACE_DELAY_THRESHOLD_HOURS', 12),

    /*
    |--------------------------------------------------------------------------
    | Delay Severity Rules (in hours)
    |--------------------------------------------------------------------------
    | 0–6 hours: low, >6–24 hours: medium, >24 hours: high
    */
    'severity_rules' => [
        'low_max_hours'    => 6,
        'medium_max_hours' => 24,
    ],

    /*
    |--------------------------------------------------------------------------
    | External APIs
    |--------------------------------------------------------------------------
    */
    'external' => [
        'openweather_api_key' => env('OPENWEATHER_API_KEY', ''),
        'nominatim_user_agent' => env('NOMINATIM_USER_AGENT', 'CargoTrace/1.0 (contact@cargotrace.test)'),
        'timeout_seconds' => (int) env('EXTERNAL_API_TIMEOUT', 10),
    ],
];
