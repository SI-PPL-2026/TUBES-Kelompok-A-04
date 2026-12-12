<?php

namespace App\Http\Requests;

use App\Models\ItemBuku;
use App\Models\Peminjaman;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StorePeminjamanRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'id_siswa' => ['required', 'integer', 'exists:siswa,id_siswa'],
            'id_item_buku' => [
                'required',
                'integer',
                Rule::exists('item_buku', 'id_item_buku')->where('status_buku', 'Tersedia'),
            ],
            'jenis_peminjaman' => ['required', Rule::in([Peminjaman::JENIS_HARIAN, Peminjaman::JENIS_SEMESTER])],
            'tanggal_peminjaman' => ['required', 'date'],
            'tanggal_harus_kembali' => ['required', 'date', 'after_or_equal:tanggal_peminjaman'],
        ];
    }

    public function messages(): array
    {
        return [
            'id_siswa.required' => 'Siswa wajib dipilih.',
            'id_item_buku.required' => 'Buku wajib dipilih.',
            'id_item_buku.exists' => 'Buku tidak tersedia atau sedang dipinjam.',
            'jenis_peminjaman.required' => 'Jenis peminjaman wajib dipilih.',
            'tanggal_peminjaman.required' => 'Tanggal pinjam wajib diisi.',
            'tanggal_harus_kembali.required' => 'Tanggal harus kembali wajib diisi.',
            'tanggal_harus_kembali.after_or_equal' => 'Tanggal harus kembali tidak boleh sebelum tanggal pinjam.',
        ];
    }
}