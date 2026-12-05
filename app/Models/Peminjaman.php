<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Peminjaman extends Model
{
    public const JENIS_HARIAN = 'Harian';
    public const JENIS_SEMESTER = 'Semester';
    public const STATUS_DIPINJAM = 'Dipinjam';
    public const STATUS_DIKEMBALIKAN = 'Dikembalikan';

    /** Hanya untuk tampilan: diturunkan dari tanggal, tidak ikut disimpan. */
    public const STATUS_TERLAMBAT = 'Terlambat';
}
