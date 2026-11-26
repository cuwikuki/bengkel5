<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\KategoriJasa;
use Illuminate\Http\Request;

class KategoriJasaController extends Controller
{
    public function index() { return redirect()->route('admin.jasa.index'); }

    public function create() { return redirect()->route('admin.jasa.index'); }

    public function edit(KategoriJasa $kategoriJasa) { return redirect()->route('admin.jasa.index'); }

    public function store(Request $r)
    {
        KategoriJasa::create($r->validate(['nama' => ['required', 'string', 'max:100']]));

        return back()->with('sukses', 'Kategori jasa ditambahkan.');
    }

    public function update(Request $r, KategoriJasa $kategoriJasa)
    {
        $kategoriJasa->update($r->validate(['nama' => ['required', 'string', 'max:100']]));

        return back()->with('sukses', 'Kategori jasa diperbarui.');
    }

    public function destroy(KategoriJasa $kategoriJasa)
    {
        if ($kategoriJasa->jasa()->exists()) {
            return back()->with('error', 'Kategori masih memiliki jasa.');
        }
        $kategoriJasa->delete();

        return back()->with('sukses', 'Kategori jasa dihapus.');
    }
}
