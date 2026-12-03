<?php

return [
    'superadmin' => [
        // ['label' => 'Dashboard', 'route' => '...'], // belum ada ->name(...) di routes/web.php
        ['label' => 'Buku', 'route' => 'admin.buku.index', 'pattern' => 'admin.buku.*'],
        ['label' => 'Kategori', 'route' => 'admin.kategori.index', 'pattern' => 'admin.kategori.*'],
        // ['label' => 'Siswa', 'route' => '...'],
        // ['label' => 'Pengguna', 'route' => '...'],
        ['label' => 'Jenis Denda', 'route' => 'admin.jenis-denda.index', 'pattern' => 'admin.jenis-denda.*'],
        ['label' => 'Aturan', 'route' => 'admin.aturan.index', 'pattern' => 'admin.aturan.*'],
    ],

    'penjaga' => [
        // ['label' => 'Peminjaman', 'route' => '...'],
        ['label' => 'Denda', 'route' => 'petugas.denda.index', 'pattern' => 'petugas.denda.*'],
    ],
];