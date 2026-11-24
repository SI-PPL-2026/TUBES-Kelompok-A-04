<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StorePenggunaRequest;
use App\Http\Requests\UpdatePenggunaRequest;
use App\Models\Pengguna;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class PenggunaController extends Controller
{
    public function index(): View
    {
        $query = Pengguna::query();

        if ($q = request('q')) {
            $query->where('nama_pengguna', 'like', "%{$q}%")
                ->orWhere('username_pengguna', 'like', "%{$q}%");
        }
        return view('admin.pengguna.index', [
            'pengguna' => $query->paginate(10)->withQueryString(),
        ]);
    }

    public function store(StorePenggunaRequest $request): RedirectResponse
    {
        Pengguna::create($request->validated());
        return redirect()->route('admin.pengguna.index');
    }

    public function update(UpdatePenggunaRequest $request, int $pengguna): RedirectResponse
    {
        $data = array_filter($request->validated(), fn($value) => filled($value));
        Pengguna::findOrFail($pengguna)->update($data);

        return redirect()->route('admin.pengguna.index');
    }

    public function destroy(int $pengguna): RedirectResponse
    {
        Pengguna::findOrFail($pengguna)->delete();
        return redirect()->route('admin.pengguna.index');
    }
}
