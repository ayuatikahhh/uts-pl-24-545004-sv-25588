<?php

return [

    /*
    | Tempat menyimpan angka metrik.
    | "redis"  : dipakai bersama oleh semua proses PHP (wajib di container,
    |            karena "artisan serve" tidak berbagi memori antar-permintaan).
    | "memory" : hanya untuk pengujian otomatis, tanpa Redis.
    */
    'storage' => env('METRICS_STORAGE', 'redis'),

    // Nomor database Redis khusus metrik (0 = bawaan, 1 = cache Laravel).
    'redis_database' => (int) env('METRICS_REDIS_DB', 2),

];