<?php

namespace App\Http\Requests;

use App\Models\Pengguna;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdatePenggunaRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $idPengguna = $this->route('pengguna');

        return [
            'nama_pengguna'     => ['required', 'string', 'max:255'],
            'username_pengguna' => [
                'required',
                'string',
                'max:255',
                Rule::unique('pengguna', 'username_pengguna')->ignore($idPengguna, 'id_pengguna'),
            ],
            'password_pengguna' => ['nullable', 'string', 'min:4'],
            'role_pengguna'     => ['required', Rule::in([Pengguna::ROLE_SUPERADMIN, Pengguna::ROLE_PENJAGA])],
        ];
    }
}