<?php

return [

    /*
    | Identitas dan periode aktif. Ubah lewat file .env.
    */
    'nama' => env('SEKOLAH_NAMA', 'SMK Negeri 1 Tilatang Kamang'),
    'alamat' => env('SEKOLAH_ALAMAT', 'Kabupaten Agam'),
    'tahun_ajaran' => env('TAHUN_AJARAN', '2026/2027'),
    'semester' => env('SEMESTER', 'Ganjil'),

    /*
    | KKM bawaan untuk mata pelajaran baru.
    */
    'kkm' => 75,

    /*
    | Bobot nilai akhir (persen). Totalnya harus 100.
    */
    'bobot' => [
        'tugas' => 30,
        'uts' => 30,
        'uas' => 40,
    ],

    /*
    | Batas bawah predikat. Nilai di bawah batas terakhir mendapat E.
    */
    'predikat' => [
        'A' => 90,
        'B' => 80,
        'C' => 70,
        'D' => 60,
    ],
];
