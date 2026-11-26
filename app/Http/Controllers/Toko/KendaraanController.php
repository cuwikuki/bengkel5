<?php

namespace App\Http\Controllers\Toko;

use App\Http\Controllers\Controller;
use App\Models\Kendaraan;
use Illuminate\Http\Request;

class KendaraanController extends Controller
{
    private function aturan(): array
    {
        return [
            'merek' => ['required', 'string', 'max:50'],
            'model' => ['required', 'string', 'max:80'],
            'tahun' => ['nullable', 'integer', 'min:1970', 'max:'.(date('Y') + 1)],
            'plat_nomor' => ['nullable', 'string', 'max:20'],
        ];
    }

    public function index()
    {
        $kendaraan = auth()->user()->kendaraan()->latest()->get();

        return view('toko.akun.kendaraan', compact('kendaraan'));
    }

    public function store(Request $request)
    {
        auth()->user()->kendaraan()->create($request->validate($this->aturan()));

        return back()->with('sukses', 'Kendaraan ditambahkan. Kini katalog dapat menandai produk yang cocok untuk kendaraan Anda.');
    }

    public function update(Request $request, Kendaraan $kendaraan)
    {
        abort_unless($kendaraan->pengguna_id === auth()->id(), 403);
        $kendaraan->update($request->validate($this->aturan()));

        return back()->with('sukses', 'Data kendaraan diperbarui.');
    }

    public function destroy(Kendaraan $kendaraan)
    {
        abort_unless($kendaraan->pengguna_id === auth()->id(), 403);
        $kendaraan->delete();

        return back()->with('sukses', 'Kendaraan dihapus.');
    }
}
