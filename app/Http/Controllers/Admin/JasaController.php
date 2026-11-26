<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Jasa;
use App\Models\KategoriJasa;
use App\Services\Aktivitas;
use Illuminate\Http\Request;

class JasaController extends Controller
{
    public function index()
    {
        $kategoriJasa = KategoriJasa::withCount('jasa')->orderBy('nama')->get();
        $jasa = Jasa::with('kategori')->orderBy('kategori_jasa_id')->orderBy('nama')->get();

        return view('admin.jasa', compact('kategoriJasa', 'jasa'));
    }

    private function data(Request $r): array
    {
        $d = $r->validate([
            'kategori_jasa_id' => ['required', 'exists:kategori_jasa,id'],
            'nama' => ['required', 'string', 'max:150'],
            'deskripsi' => ['nullable', 'string', 'max:1000'],
            'harga' => ['nullable', 'numeric', 'min:0'],
            'durasi_menit' => ['required', 'integer', 'min:15', 'max:1440'],
        ]);
        $d['perlu_konfirmasi_harga'] = $r->boolean('perlu_konfirmasi_harga') || $d['harga'] === null;
        $d['tersedia'] = $r->boolean('tersedia');

        return $d;
    }

    public function create() { return redirect()->route('admin.jasa.index'); }

    public function edit(Jasa $jasa) { return redirect()->route('admin.jasa.index'); }

    public function store(Request $r)
    {
        $j = Jasa::create($this->data($r));
        Aktivitas::catat('tambah_jasa', "Menambah jasa {$j->nama}", $j);

        return back()->with('sukses', 'Jasa ditambahkan.');
    }

    public function update(Request $r, Jasa $jasa)
    {
        $jasa->update($this->data($r));
        Aktivitas::catat('ubah_jasa', "Mengubah jasa {$jasa->nama}", $jasa);

        return back()->with('sukses', 'Jasa diperbarui.');
    }

    public function destroy(Jasa $jasa)
    {
        $jasa->delete();

        return back()->with('sukses', 'Jasa dihapus.');
    }
}
