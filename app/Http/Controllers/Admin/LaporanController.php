<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\ItemPesanan;
use App\Models\Pesanan;
use App\Models\Produk;
use Carbon\Carbon;
use Illuminate\Http\Request;

/** A4: laporan penjualan & rekap stok */
class LaporanController extends Controller
{
    public function index(Request $request)
    {
        $dari = $request->filled('dari') ? Carbon::parse($request->dari)->startOfDay() : now()->startOfMonth();
        $sampai = $request->filled('sampai') ? Carbon::parse($request->sampai)->endOfDay() : now()->endOfDay();
        $sumber = $request->input('sumber');

        $basis = Pesanan::where('status', '!=', 'dibatalkan')->where('status_pembayaran', 'lunas')
            ->whereBetween('created_at', [$dari, $sampai])
            ->when($sumber, fn ($q) => $q->where('sumber', $sumber));

        $idPesanan = (clone $basis)->pluck('id');
        $item = ItemPesanan::with('produk.kategori')->whereIn('pesanan_id', $idPesanan)->get();
        $hpp = $item->sum(fn ($i) => $i->jumlah * (float) ($i->produk?->harga_modal ?? 0));
        $omzetProduk = (float) $item->sum('subtotal');

        $jasaSelesai = Booking::where('status', 'selesai')->where('jenis', 'mandiri')->whereBetween('jadwal_mulai', [$dari, $sampai])->sum('total_harga_jasa');

        $ringkas = [
            'omzet' => (float) (clone $basis)->sum('total_bayar'),
            'omzet_produk' => $omzetProduk,
            'omzet_jasa' => (float) (clone $basis)->sum('subtotal_jasa') + (float) $jasaSelesai,
            'laba_kotor' => $omzetProduk - $hpp,
            'transaksi' => (clone $basis)->count(),
            'barang_terjual' => (int) $item->sum('jumlah'),
            'online' => (float) (clone $basis)->where('sumber', 'online')->sum('total_bayar'),
            'kasir' => (float) (clone $basis)->where('sumber', 'kasir')->sum('total_bayar'),
        ];

        $harian = [];
        $hari = $dari->copy();
        $data = (clone $basis)->get(['created_at', 'total_bayar', 'sumber'])->groupBy(fn ($p) => $p->created_at->toDateString());
        while ($hari->lte($sampai) && count($harian) < 62) {
            $baris = $data->get($hari->toDateString(), collect());
            $harian[] = ['label' => $hari->format('d/m'), 'online' => (float) $baris->where('sumber', 'online')->sum('total_bayar'), 'kasir' => (float) $baris->where('sumber', 'kasir')->sum('total_bayar')];
            $hari->addDay();
        }

        $produkTerlaris = $item->groupBy('nama_produk')->map(fn ($g) => ['nama' => $g->first()->nama_produk, 'qty' => $g->sum('jumlah'), 'omzet' => $g->sum('subtotal')])
            ->sortByDesc('qty')->take(10)->values();
        $perKategori = $item->groupBy(fn ($i) => $i->produk?->kategori?->nama ?? 'Lainnya')->map(fn ($g) => $g->sum('subtotal'))->sortDesc();

        $transaksi = (clone $basis)->with('pengguna')->latest()->paginate(15)->withQueryString();

        $stok = [
            'nilai_modal' => (float) Produk::aktif()->selectRaw('SUM(stok * harga_modal) n')->value('n'),
            'nilai_jual' => (float) Produk::aktif()->selectRaw('SUM(stok * harga) n')->value('n'),
            'unit' => (int) Produk::aktif()->sum('stok'),
            'menipis' => Produk::aktif()->with('kategori')->whereColumn('stok', '<=', 'stok_minimum')->orderBy('stok')->get(),
        ];

        return view('admin.laporan', compact('dari', 'sampai', 'ringkas', 'harian', 'produkTerlaris', 'perKategori', 'transaksi', 'stok'));
    }
}
