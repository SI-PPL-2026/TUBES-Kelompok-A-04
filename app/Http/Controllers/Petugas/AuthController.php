<?php

namespace App\Http\Controllers;

use App\Http\Requests\LoginRequest;
use App\Models\Pengguna;
use App\Support\Peran;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\View\View;

class AuthController extends Controller
{
    public function pilihPeran(): View
    {
        return view('auth.pilih-peran', [
            'peran' => Peran::semua(),
        ]);
    }

    public function create(string $peran): View
    {
        $info = Peran::dariSlug($peran);

        return view('auth.login', [
            'peran' => $info,
        ]);
    }

    public function store(LoginRequest $request, string $peran): RedirectResponse
    {
        $info = Peran::dariSlug($peran);
        $kredensial = $request->validated();

        $pengguna = Pengguna::where('username_pengguna', $kredensial['username_pengguna'])
            ->where('role_pengguna', $info['role'])
            ->first();

        // Mendukung password yang sudah di-hash (bcrypt) maupun plain-text (seperti di tabel pengguna saat ini)
        $passwordCocok = $pengguna && (
            Hash::check($kredensial['password_pengguna'], $pengguna->password_pengguna)
            || $kredensial['password_pengguna'] === $pengguna->password_pengguna
        );

        if (! $passwordCocok) {
            return back()
                ->withInput($request->only('username_pengguna'))
                ->withErrors([
                    'username_pengguna' => 'Username atau password salah, atau akun tidak sesuai peran ' . $info['role'] . '.',
                ]);
        }

        Auth::login($pengguna);
        $request->session()->regenerate();

        return redirect()->route($info['beranda']);
    }

    public function destroy(Request $request): RedirectResponse
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('pilih-peran');
    }
}