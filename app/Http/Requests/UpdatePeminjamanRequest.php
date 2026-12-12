<?php

namespace App\Http\Requests;

use App\Models\Peminjaman;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdatePeminjamanRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $peminjaman = $this->route('peminjaman');

        return [
            'id_siswa' => ['required', 'integer', 'exists:siswa,id_siswa'],
            'id_item_buku' => [
                'required',
                'integer',
                Rule::exists('item_buku', 'id_item_buku')->where(function ($query) use ($peminjaman) {
                    $query->where('status_buku', 'Tersedia')
                          ->orWhere('id_item_buku', $peminjaman?->id_item_buku);
                }),
            ],
            'jenis_peminjaman' => ['required', Rule::in([Peminjaman::JENIS_HARIAN, Peminjaman::JENIS_SEMESTER])],
            'tanggal_peminjaman' => ['required', 'date'],
            'tanggal_harus_kembali' => ['required', 'date', 'after_or_equal:tanggal_peminjaman'],
            'status_peminjaman' => ['required', Rule::in([Peminjaman::STATUS_DIPINJAM, Peminjaman::STATUS_DIKEMBALIKAN])],
            'tanggal_kembali' => [
                'nullable',
                'required_if:status_peminjaman,' . Peminjaman::STATUS_DIKEMBALIKAN,
                'date',
                'after_or_equal:tanggal_peminjaman',
            ],
        ];
    }

    public function messages(): array
    {
        return [
            'id_siswa.required' => 'Siswa wajib dipilih.',
            'id_item_buku.required' => 'Buku wajib dipilih.',
            'id_item_buku.exists' => 'Buku tidak tersedia atau sedang dipinjam.',
            'tanggal_harus_kembali.after_or_equal' => 'Tanggal harus kembali tidak boleh sebelum tanggal pinjam.',
            'tanggal_kembali.required_if' => 'Tanggal kembali wajib diisi jika status dikembalikan.',
            'tanggal_kembali.after_or_equal' => 'Tanggal kembali tidak boleh sebelum tanggal pinjam.',
        ];
    }
}