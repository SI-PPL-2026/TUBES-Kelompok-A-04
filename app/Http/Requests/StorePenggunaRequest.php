<?php

namespace App\Http\Requests;

use App\Models\Pengguna;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StorePenggunaRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'nama_pengguna'     => ['required', 'string', 'max:255'],
            'username_pengguna' => ['required', 'string', 'max:255', 'unique:pengguna,username_pengguna'],
            'password_pengguna' => ['required', 'string', 'min:4'],
            'role_pengguna'     => ['required', Rule::in([Pengguna::ROLE_SUPERADMIN, Pengguna::ROLE_PENJAGA])],
        ];
    }
}