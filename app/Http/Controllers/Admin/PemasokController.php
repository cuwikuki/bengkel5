<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Pemasok;
use App\Services\Aktivitas;
use Illuminate\Http\Request;

class PemasokController extends Controller
{
    public function index(Request $request)
    {
        $pemasok = Pemasok::withCount('penerimaan')
            ->when($request->filled('q'), fn ($q) => $q->where('nama', 'like', '%'.$request->q.'%'))
            ->orderBy('nama')->paginate(15)->withQueryString();

        return view('admin.pemasok', compact('pemasok'));
    }

    private function data(Request $r): array
    {
        return $r->validate(['nama' => ['required', 'string', 'max:150'], 'telepon' => ['nullable', 'string', 'max:20'], 'alamat' => ['nullable', 'string', 'max:500']]);
    }

    public function create() { return redirect()->route('admin.pemasok.index'); }

    public function edit(Pemasok $pemasok) { return redirect()->route('admin.pemasok.index'); }

    public function store(Request $r)
    {
        $p = Pemasok::create($this->data($r));
        Aktivitas::catat('tambah_pemasok', "Menambah pemasok {$p->nama}", $p);

        return back()->with('sukses', 'Pemasok ditambahkan.');
    }

    public function update(Request $r, Pemasok $pemasok)
    {
        $pemasok->update($this->data($r));

        return back()->with('sukses', 'Pemasok diperbarui.');
    }

    public function destroy(Pemasok $pemasok)
    {
        $pemasok->delete();
        Aktivitas::catat('hapus_pemasok', "Menghapus pemasok {$pemasok->nama}");

        return back()->with('sukses', 'Pemasok dihapus.');
    }
}
