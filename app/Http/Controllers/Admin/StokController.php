<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\MutasiStok;
use App\Models\Produk;
use App\Services\Aktivitas;
use App\Services\StokService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

/** A5: riwayat mutasi keluar-masuk barang, filter tanggal & produk */
class StokController extends Controller
{
    public function index(Request $request)
    {
        $query = MutasiStok::with(['produk', 'pembuat', 'referensi'])
            ->when($request->filled('produk'), fn ($q) => $q->where('produk_id', $request->produk))
            ->when($request->filled('tipe'), fn ($q) => $q->where('tipe', $request->tipe))
            ->when($request->filled('dari'), fn ($q) => $q->whereDate('created_at', '>=', $request->dari))
            ->when($request->filled('sampai'), fn ($q) => $q->whereDate('created_at', '<=', $request->sampai));

        $ringkas = [
            'masuk' => (int) (clone $query)->where('jumlah', '>', 0)->sum('jumlah'),
            'keluar' => (int) abs((clone $query)->where('jumlah', '<', 0)->sum('jumlah')),
        ];
        $mutasi = $query->latest()->latest('id')->paginate(20)->withQueryString();
        $produk = Produk::withTrashed()->orderBy('nama')->get(['id', 'nama', 'stok']);

        return view('admin.stok', compact('mutasi', 'produk', 'ringkas'));
    }

    public function penyesuaian(Request $request)
    {
        $data = $request->validate([
            'produk_id' => ['required', 'exists:produk,id'],
            'stok_fisik' => ['required', 'integer', 'min:0'],
            'catatan' => ['required', 'string', 'max:200'],
        ], [], ['stok_fisik' => 'stok fisik', 'catatan' => 'alasan']);
        $produk = Produk::findOrFail($data['produk_id']);
        $selisih = (int) $data['stok_fisik'] - (int) $produk->stok;
        if ($selisih === 0) {
            return back()->with('sukses', 'Stok sistem sudah sama dengan stok fisik.');
        }
        DB::transaction(fn () => StokService::ubah($produk, $selisih, 'penyesuaian', null, $data['catatan']));
        Aktivitas::catat('penyesuaian_stok', "Penyesuaian stok {$produk->nama}: ".($selisih > 0 ? '+' : '').$selisih, $produk);

        return back()->with('sukses', "Stok {$produk->nama} disesuaikan menjadi {$data['stok_fisik']}.");
    }
}
