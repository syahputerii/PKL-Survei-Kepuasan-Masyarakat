<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Delay internal dari Fonnte
    |--------------------------------------------------------------------------
    | Delay ini dikirim ke API Fonnte, misalnya "15-35".
    | Jangan terlalu kecil agar pola kirim tidak terlalu rapat.
    */
    'min_delay_seconds' => env('WA_MIN_DELAY', 15),
    'max_delay_seconds' => env('WA_MAX_DELAY', 35),

    /*
    |--------------------------------------------------------------------------
    | Cooldown per nomor penerima
    |--------------------------------------------------------------------------
    | Mencegah nomor yang sama dikirimi lagi dalam waktu terlalu dekat.
    */
    'cooldown_minutes' => env('WA_COOLDOWN_MINUTES', 10),

    /*
    |--------------------------------------------------------------------------
    | Kuota global request masuk
    |--------------------------------------------------------------------------
    | Ini membatasi seberapa banyak data baru boleh masuk ke antrean.
    */
    'quota_per_minute' => env('WA_QUOTA_PER_MINUTE', 6),
    'quota_per_hour'   => env('WA_QUOTA_PER_HOUR', 40),

    /*
    |--------------------------------------------------------------------------
    | Jeda antar job queue
    |--------------------------------------------------------------------------
    | Ini jeda tambahan di worker sebelum kirim ke Fonnte.
    | Fungsinya agar antar pesan tidak terlalu berdekatan.
    */
    'queue_min_gap_seconds' => env('WA_QUEUE_MIN_GAP', 25),
    'queue_max_gap_seconds' => env('WA_QUEUE_MAX_GAP', 60),

    /*
    |--------------------------------------------------------------------------
    | Simulasi typing di Fonnte
    |--------------------------------------------------------------------------
    | Bisa true/false. Default true.
    */
    'typing' => env('WA_TYPING', true),

    /*
    |--------------------------------------------------------------------------
    | Pengaturan queue WhatsApp
    |--------------------------------------------------------------------------
    */
    'queue_name'    => env('WA_QUEUE_NAME', 'whatsapp'),
    'queue_tries'   => env('WA_QUEUE_TRIES', 2),
    'queue_timeout' => env('WA_QUEUE_TIMEOUT', 180),

    /*
    |--------------------------------------------------------------------------
    | Lock untuk single device
    |--------------------------------------------------------------------------
    | Karena hanya ada satu device Fonnte, kita pakai lock global.
    */
    'lock_seconds' => env('WA_LOCK_SECONDS', 120),

    /*
    |--------------------------------------------------------------------------
    | Jika lock sedang dipakai, job akan dilepas kembali ke antrean
    |--------------------------------------------------------------------------
    | Delay release dibuat acak agar tidak tabrakan terus.
    */
    'lock_release_min_seconds' => env('WA_LOCK_RELEASE_MIN', 20),
    'lock_release_max_seconds' => env('WA_LOCK_RELEASE_MAX', 60),
];