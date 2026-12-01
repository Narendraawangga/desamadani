<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Konfigurasi Periode & Tahun Data PODES BPS Kolaka Utara
    |--------------------------------------------------------------------------
    |
    | Konfigurasi ini mengatur label periode survei yang tampil di navbar admin,
    | kartu ringkasan desa, dan seluruh portal publik.
    |
    | Saat terjadi pergantian tahun atau rilis survei PODES baru, nilai ini dapat
    | diubah langsung melalui file .env (PODES_PERIODE_LABEL) atau di file ini
    | tanpa harus mengubah baris kode template Blade.
    |
    */
    'periode_label' => env('PODES_PERIODE_LABEL', 'PODES 2024-2025'),

    // Tahun rilis pengolahan data PODES terakhir
    'tahun_rilis' => env('PODES_TAHUN_RILIS', 2025),

    // Rentang tahun pendataan lapangan & pembaruan basis data
    'tahun_basis' => env('PODES_TAHUN_BASIS', '2024–2025'),

    // Nama resmi survei
    'nama_survei' => env('PODES_NAMA_SURVEI', 'Pendataan Potensi Desa (PODES)'),
];
