<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\ItemPesanan;
use App\Models\LogAktivitas;
use App\Models\Pesanan;
use App\Models\Produk;
use App\Services\JadwalService;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    /** F-02 / A4: dashboard operasional & ambang stok */
    public function index()
    {
        $lunas = fn () => Pesanan::where('status', '!=', 'dibatalkan')->where('status_pembayaran', 'lunas');

        $stat = [
            'pendapatan_hari_ini' => (float) $lunas()->whereDate('created_at', today())->sum('total_bayar'),
            'pendapatan_bulan_ini' => (float) $lunas()->whereBetween('created_at', [now()->startOfMonth(), now()])->sum('total_bayar'),
            'pendapatan_bulan_lalu' => (float) $lunas()->whereBetween('created_at', [now()->subMonthNoOverflow()->startOfMonth(), now()->subMonthNoOverflow()->endOfMonth()])->sum('total_bayar'),
            'transaksi_hari_ini' => Pesanan::where('status', '!=', 'dibatalkan')->whereDate('created_at', today())->count(),
            'pesanan_perlu_proses' => Pesanan::whereIn('status', ['pembayaran_dikonfirmasi', 'diproses'])->count(),
            'booking_hari_ini' => Booking::aktif()->whereDate('jadwal_mulai', today())->count() + Booking::where('status', 'selesai')->whereDate('jadwal_mulai', today())->count(),
            'stok_menipis' => Produk::aktif()->whereColumn('stok', '<=', 'stok_minimum')->count(),
            'nilai_stok' => (float) Produk::aktif()->selectRaw('SUM(stok * harga_modal) as n')->value('n'),
        ];

        // Grafik 14 hari: online vs kasir
        $grafik = collect(range(13, 0))->map(function ($h) {
            $tgl = now()->subDays($h)->toDateString();
            $q = Pesanan::where('status', '!=', 'dibatalkan')->where('status_pembayaran', 'lunas')->whereDate('created_at', $tgl);

            return [
                'label' => now()->subDays($h)->format('d/m'),
                'online' => (float) (clone $q)->where('sumber', 'online')->sum('total_bayar'),
                'kasir' => (float) (clone $q)->where('sumber', 'kasir')->sum('total_bayar'),
            ];
        });

        $terlaris = ItemPesanan::selectRaw('produk_id, nama_produk, SUM(jumlah) as qty, SUM(subtotal) as omzet')
            ->whereHas('pesanan', fn ($q) => $q->where('status', '!=', 'dibatalkan')->where('created_at', '>=', now()->subDays(30)))
            ->groupBy('produk_id', 'nama_produk')->orderByDesc('qty')->take(5)->get();

        $stokMenipis = Produk::aktif()->with(['kategori', 'gambarUtama'])->whereColumn('stok', '<=', 'stok_minimum')->orderBy('stok')->take(6)->get();
        $bookingHariIni = Booking::with(['montir', 'jasa', 'pengguna', 'kendaraan'])->whereDate('jadwal_mulai', today())
            ->whereNotIn('status', ['dibatalkan', 'ditolak'])->orderBy('jadwal_mulai')->get();
        $pesananTerbaru = Pesanan::with('pengguna')->latest()->take(6)->get();
        $aktivitas = LogAktivitas::with('pengguna')->latest()->take(6)->get();
        $montir = JadwalService::bebanMontir(now());

        return view('admin.dashboard', compact('stat', 'grafik', 'terlaris', 'stokMenipis', 'bookingHariIni', 'pesananTerbaru', 'aktivitas', 'montir'));
    }

    public function log(Request $request)
    {
        $log = LogAktivitas::with('pengguna')
            ->when($request->filled('q'), fn ($q) => $q->where('deskripsi', 'like', '%'.$request->q.'%'))
            ->latest()->paginate(25)->withQueryString();

        return view('admin.log', compact('log'));
    }
}
