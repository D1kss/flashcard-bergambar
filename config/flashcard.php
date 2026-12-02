<?php

return [
    // Alamat dasar yang ditanam di dalam QR Code.
    'public_url' => env('FLASHCARD_PUBLIC_URL') ?: env('APP_URL', 'http://localhost:8000'),

    // Kata sandi halaman admin. Wajib diisi di file .env
    'admin_password' => env('ADMIN_PASSWORD'),
];
