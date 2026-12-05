<?php

return [
    'superadmin' => [
        ['label' => 'Dashboard', 'route' => 'admin.dashboard.index', 'pattern' => 'admin.dashboard.*'], // belum ada ->name(...) di routes/web.php
        ['label' => 'Buku', 'route' => 'admin.buku.index', 'pattern' => 'admin.buku.*'],
        ['label' => 'Kategori', 'route' => 'admin.kategori.index', 'pattern' => 'admin.kategori.*'],
        ['label' => 'Siswa', 'route' => 'admin.siswa.index', 'pattern' => 'admin.siswa.*'],
        ['label' => 'Pengguna', 'route' => 'admin.pengguna.index', 'pattern' => 'admin.pengguna.*'],
        ['label' => 'Jenis Denda', 'route' => 'admin.jenis-denda.index', 'pattern' => 'admin.jenis-denda.*'],
        ['label' => 'Aturan', 'route' => 'admin.aturan.index', 'pattern' => 'admin.aturan.*'],
    ],

    'penjaga' => [
        // ['label' => 'Peminjaman', 'route' => '...'],
        ['label' => 'Denda', 'route' => 'petugas.denda.index', 'pattern' => 'petugas.denda.*'],
        ['label' => 'Kategori', 'route' => 'admin.kategori.index'],
        ['label' => 'Siswa', 'route' => 'admin.siswa.index'],
        ['label' => 'Jenis Denda', 'route' => 'admin.jenis-denda.index'],
        ['label' => 'Aturan', 'route' => 'admin.aturan.index'],
    ],
];