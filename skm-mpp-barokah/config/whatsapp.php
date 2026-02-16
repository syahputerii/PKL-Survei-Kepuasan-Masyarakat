<?php

return [
    'min_delay_seconds' => env('WA_MIN_DELAY', 8),
    'max_delay_seconds' => env('WA_MAX_DELAY', 20),
    'cooldown_minutes'  => env('WA_COOLDOWN_MINUTES', 10),

    'quota_per_minute'  => env('WA_QUOTA_PER_MINUTE', 12),
    'quota_per_hour'    => env('WA_QUOTA_PER_HOUR', 120),
];