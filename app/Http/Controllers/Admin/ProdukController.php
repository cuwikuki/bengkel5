<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\GambarProduk;
use App\Models\Kategori;
use App\Models\Produk;
use App\Services\Aktivitas;
use App\Services\StokService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class ProdukController extends Controller
{
    public function index(Request $request)
    {
        $produk = Produk::with(['kategori', 'gambarUtama'])
            ->when($request->filled('q'), fn ($q) => $q->where(fn ($w) => $w->where('nama', 'like', '%'.$request->q.'%')->orWhere('merek', 'like', '%'.$request->q.'%')))
            ->when($request->filled('kategori'), fn ($q) => $q->where('kategori_id', $request->kategori))
            ->when($request->input('stok') === 'menipis', fn ($q) => $q->whereColumn('stok', '<=', 'stok_minimum')->where('stok', '>', 0))
            ->when($request->input('stok') === 'habis', fn ($q) => $q->where('stok', 0))
            ->when($request->input('status') === 'nonaktif', fn ($q) => $q->where('aktif', false))
            ->orderBy($request->input('urut') === 'stok' ? 'stok' : 'nama')
            ->paginate(15)->withQueryString();

        $kategori = Kategori::orderBy('nama')->get();
        $ringkas = [
            'total' => Produk::count(),
            'menipis' => Produk::whereColumn('stok', '<=', 'stok_minimum')->where('stok', '>', 0)->count(),
            'habis' => Produk::where('stok', 0)->count(),
            'nonaktif' => Produk::where('aktif', false)->count(),
        ];

        return view('admin.produk.index', compact('produk', 'kategori', 'ringkas'));
    }

    public function show(Produk $produk)
    {
        $produk->load(['kategori', 'gambar']);
        $mutasi = $produk->mutasi()->with('pembuat')->paginate(10);
        $terjual30 = $produk->itemPesanan()->whereHas('pesanan', fn ($q) => $q->where('status', '!=', 'dibatalkan')->where('created_at', '>=', now()->subDays(30)))->sum('jumlah');

        return view('admin.produk.show', compact('produk', 'mutasi', 'terjual30'));
    }

    private function aturan(?Produk $produk = null): array
    {
        return [
            'kategori_id' => ['required', 'exists:kategori,id'],
            'nama' => ['required', 'string', 'max:150'],
            'merek' => ['nullable', 'string', 'max:100'],
            'jenis_kendaraan' => ['required', Rule::in(['motor', 'mobil', 'universal'])],
            'deskripsi' => ['nullable', 'string', 'max:2000'],
            'spesifikasi' => ['nullable', 'string', 'max:3000'],
            'keunggulan' => ['nullable', 'string', 'max:2000'],
            'kompatibilitas' => ['nullable', 'string', 'max:1000'],
            'garansi' => ['nullable', 'string', 'max:100'],
            'harga' => ['required', 'numeric', 'min:0'],
            'harga_modal' => ['nullable', 'numeric', 'min:0'],
            'stok' => [$produk ? 'nullable' : 'required', 'integer', 'min:0'],
            'stok_minimum' => ['required', 'integer', 'min:0'],
            'gambar' => ['nullable', 'array', 'max:5'],
            'gambar.*' => ['image', 'max:2048'],
        ];
    }

    public function create()
    {
        return view('admin.produk.form', ['produk' => new Produk(['jenis_kendaraan' => 'universal', 'stok_minimum' => 5, 'aktif' => true, 'bisa_preorder' => true]), 'kategori' => Kategori::orderBy('nama')->get()]);
    }

    public function store(Request $request)
    {
        $data = $request->validate($this->aturan());
        $produk = DB::transaction(function () use ($request, $data) {
            $stokAwal = (int) $data['stok'];
            $produk = Produk::create(collect($data)->except(['gambar', 'stok'])->all() + [
                'slug' => $this->slugUnik($data['nama']),
                'harga_modal' => $data['harga_modal'] ?? 0,
                'aktif' => $request->boolean('aktif'),
                'bisa_preorder' => $request->boolean('bisa_preorder'),
                'stok' => 0,
            ]);
            if ($stokAwal > 0) {
                StokService::ubah($produk, $stokAwal, 'penyesuaian', null, 'Stok awal produk baru');
            }
            $this->simpanGambar($request, $produk);

            return $produk;
        });
        Aktivitas::catat('tambah_produk', "Menambahkan produk {$produk->nama}", $produk);

        return redirect()->route('admin.produk.index')->with('sukses', "Produk <b>{$produk->nama}</b> ditambahkan.");
    }

    public function edit(Produk $produk)
    {
        return view('admin.produk.form', ['produk' => $produk->load('gambar'), 'kategori' => Kategori::orderBy('nama')->get()]);
    }

    public function update(Request $request, Produk $produk)
    {
        $data = $request->validate($this->aturan($produk));
        $produk->update(collect($data)->except(['gambar', 'stok'])->all() + [
            'slug' => $produk->nama === $data['nama'] ? $produk->slug : $this->slugUnik($data['nama'], $produk->id),
            'harga_modal' => $data['harga_modal'] ?? 0,
            'aktif' => $request->boolean('aktif'),
            'bisa_preorder' => $request->boolean('bisa_preorder'),
        ]);
        $this->simpanGambar($request, $produk);
        Aktivitas::catat('ubah_produk', "Mengubah produk {$produk->nama}", $produk);

        return redirect()->route('admin.produk.index')->with('sukses', "Produk <b>{$produk->nama}</b> diperbarui. Stok diubah melalui menu Barang Masuk / Penyesuaian Stok.");
    }

    public function destroy(Produk $produk)
    {
        $produk->update(['aktif' => false]);
        $produk->delete();
        Aktivitas::catat('hapus_produk', "Menghapus produk {$produk->nama}", $produk);

        return back()->with('sukses', 'Produk dihapus dari katalog (riwayat transaksi tetap tersimpan).');
    }

    public function hapusGambar(GambarProduk $gambar)
    {
        File::delete(public_path($gambar->lokasi_file));
        $produk = $gambar->produk;
        $gambar->delete();
        if ($produk && ! $produk->gambar()->where('utama', true)->exists()) {
            $produk->gambar()->first()?->update(['utama' => true]);
        }

        return back()->with('sukses', 'Gambar dihapus.');
    }

    private function simpanGambar(Request $request, Produk $produk): void
    {
        if (! $request->hasFile('gambar')) {
            return;
        }
        $folder = public_path('uploads/produk');
        File::ensureDirectoryExists($folder);
        $adaUtama = $produk->gambar()->where('utama', true)->exists();
        foreach ($request->file('gambar') as $file) {
            $nama = $produk->id.'-'.Str::random(8).'.'.$file->extension();
            $file->move($folder, $nama);
            $produk->gambar()->create(['lokasi_file' => 'uploads/produk/'.$nama, 'utama' => ! $adaUtama]);
            $adaUtama = true;
        }
    }

    private function slugUnik(string $nama, ?int $kecuali = null): string
    {
        $slug = Str::slug($nama);
        $asal = $slug;
        $i = 2;
        while (Produk::withTrashed()->where('slug', $slug)->when($kecuali, fn ($q) => $q->where('id', '!=', $kecuali))->exists()) {
            $slug = $asal.'-'.$i++;
        }

        return $slug;
    }
}
