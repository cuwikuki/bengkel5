<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Kategori;
use App\Services\Aktivitas;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class KategoriController extends Controller
{
    public function index()
    {
        $kategori = Kategori::withCount('produk')->orderBy('nama')->get();

        return view('admin.kategori', compact('kategori'));
    }

    private function data(Request $request): array
    {
        $data = $request->validate([
            'nama' => ['required', 'string', 'max:100'],
            'deskripsi' => ['nullable', 'string', 'max:500'],
            'ikon' => ['nullable', 'string', 'max:50'],
        ]);
        $data['slug'] = Str::slug($data['nama']);

        return $data;
    }

    public function create()
    {
        return redirect()->route('admin.kategori.index');
    }

    public function store(Request $request)
    {
        $k = Kategori::create($this->data($request));
        Aktivitas::catat('tambah_kategori', "Menambah kategori {$k->nama}", $k);

        return back()->with('sukses', 'Kategori ditambahkan.');
    }

    public function edit(Kategori $kategori)
    {
        return redirect()->route('admin.kategori.index');
    }

    public function update(Request $request, Kategori $kategori)
    {
        $kategori->update($this->data($request));
        Aktivitas::catat('ubah_kategori', "Mengubah kategori {$kategori->nama}", $kategori);

        return back()->with('sukses', 'Kategori diperbarui.');
    }

    public function destroy(Kategori $kategori)
    {
        if ($kategori->produk()->exists()) {
            return back()->with('error', 'Kategori masih memiliki produk, pindahkan produk terlebih dahulu.');
        }
        $kategori->delete();
        Aktivitas::catat('hapus_kategori', "Menghapus kategori {$kategori->nama}");

        return back()->with('sukses', 'Kategori dihapus.');
    }
}
