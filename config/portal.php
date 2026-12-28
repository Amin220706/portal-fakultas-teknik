<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Akun Admin Awal
    |--------------------------------------------------------------------------
    |
    | Kredensial dibaca dari .env dan tidak boleh ditulis di dalam kode.
    |
    */
    'admin_email' => env('ADMIN_EMAIL'),
    'admin_password' => env('ADMIN_PASSWORD'),

    /*
    |--------------------------------------------------------------------------
    | Penyimpanan Media
    |--------------------------------------------------------------------------
    |
    | Disk dan direktori unggahan dibaca dari konfigurasi (.env), bukan path
    | yang ditulis tetap di kode.
    |
    */
    'upload_disk' => env('UPLOAD_DISK', 'public'),
    'upload_directory' => 'uploads',
];
