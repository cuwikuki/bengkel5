<?php

namespace App\Http\Controllers\Toko;

use App\Http\Controllers\Controller;
use App\Models\Kategori;
use App\Models\Produk;
use Illuminate\Http\Request;

class ProdukController extends Controller
{
    /** F-03 Katalog + filter kategori & kompatibilitas kendaraan, F-04 status stok */
    public function index(Request $request)
    {
        $kategoriAktif = $request->filled('kategori') ? Kategori::where('slug', $request->kategori)->first() : null;
        $kendaraanSaya = auth()->check() && ! auth()->user()->isStaf() ? auth()->user()->kendaraan : collect();

        // Bila pelanggan memilih salah satu kendaraannya, isi otomatis filter "cocok untuk"
        $cocokUntuk = trim((string) $request->input('cocok'));
        if ($request->filled('kendaraan_id')) {
            $k = $kendaraanSaya->firstWhere('id', (int) $request->kendaraan_id);
            if ($k) {
                $cocokUntuk = $k->model;
            }
        }

        $query = Produk::aktif()->with(['kategori', 'gambarUtama'])
            ->when($kategoriAktif, fn ($q) => $q->where('kategori_id', $kategoriAktif->id))
            ->when($request->filled('q'), function ($q) use ($request) {
                $kata = $request->q;
                $q->where(fn ($w) => $w->where('nama', 'like', "%{$kata}%")
                    ->orWhere('merek', 'like', "%{$kata}%")
                    ->orWhere('deskripsi', 'like', "%{$kata}%")
                    ->orWhere('kompatibilitas', 'like', "%{$kata}%"));
            })
            ->when($request->filled('jenis'), fn ($q) => $q->whereIn('jenis_kendaraan', [$request->jenis, 'universal']))
            ->when($cocokUntuk !== '', fn ($q) => $q->where(fn ($w) => $w->where('kompatibilitas', 'like', "%{$cocokUntuk}%")->orWhere('kompatibilitas', 'like', '%Universal%')))
            ->when($request->filled('merek'), fn ($q) => $q->whereIn('merek', (array) $request->merek))
            ->when($request->filled('min'), fn ($q) => $q->where('harga', '>=', (int) $request->min))
            ->when($request->filled('max'), fn ($q) => $q->where('harga', '<=', (int) $request->max))
            ->when($request->input('stok') === 'ready', fn ($q) => $q->where('stok', '>', 0));

        $query = match ($request->input('urut')) {
            'termurah' => $query->orderBy('harga'),
            'termahal' => $query->orderByDesc('harga'),
            'nama' => $query->orderBy('nama'),
            'stok' => $query->orderByDesc('stok'),
            default => $query->latest(),
        };

        $produk = $query->paginate((int) $request->input('per', 12))->withQueryString();

        $semuaKategori = Kategori::withCount(['produk' => fn ($q) => $q->aktif()])->orderBy('nama')->get();
        $daftarMerek = Produk::aktif()->whereNotNull('merek')->distinct()->orderBy('merek')->pluck('merek');
        $stokTerakhir = Produk::aktif()->max('stok_diperbarui_pada');

        return view('toko.produk.index', compact('produk', 'kategoriAktif', 'semuaKategori', 'daftarMerek', 'kendaraanSaya', 'cocokUntuk', 'stokTerakhir'));
    }

    public function show(string $slug)
    {
        $produk = Produk::aktif()->with(['kategori', 'gambar'])->where('slug', $slug)->firstOrFail();
        $kendaraanSaya = auth()->check() && ! auth()->user()->isStaf() ? auth()->user()->kendaraan : collect();
        $terjual = $produk->itemPesanan()->whereHas('pesanan', fn ($p) => $p->where('status', '!=', 'dibatalkan'))->sum('jumlah');

        $terkait = Produk::aktif()->with(['kategori', 'gambarUtama'])
            ->where('kategori_id', $produk->kategori_id)->where('id', '!=', $produk->id)
            ->inRandomOrder()->take(4)->get();

        return view('toko.produk.show', compact('produk', 'kendaraanSaya', 'terkait', 'terjual'));
    }
}
