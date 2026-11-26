<?php

namespace App\Http\Controllers\Toko;

use App\Http\Controllers\Controller;
use App\Models\Pesanan;
use App\Services\PesananService;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class PesananController extends Controller
{
    private function milikSaya(string $nomor): Pesanan
    {
        return Pesanan::where('pengguna_id', auth()->id())->where('nomor_pesanan', $nomor)->firstOrFail();
    }

    public function index(Request $request)
    {
        $pesanan = Pesanan::where('pengguna_id', auth()->id())
            ->when($request->filled('status'), fn ($q) => $q->where('status', $request->status))
            ->with(['item'])->latest()->paginate(8)->withQueryString();

        return view('toko.akun.pesanan-index', compact('pesanan'));
    }

    public function show(string $nomor)
    {
        $pesanan = $this->milikSaya($nomor)->load(['item.produk.kategori', 'item.produk.gambarUtama', 'riwayat', 'pembayaran', 'booking.montir', 'booking.jasa']);

        return view('toko.akun.pesanan-show', compact('pesanan'));
    }

    /** Pembayaran simulasi: pelanggan "mentransfer", admin memverifikasi */
    public function bayar(string $nomor)
    {
        $pesanan = $this->milikSaya($nomor);
        $bayar = $pesanan->pembayaran;
        abort_unless($bayar && $bayar->status === 'menunggu' && ! $bayar->dibayar_pada, 422, 'Pembayaran tidak dapat diproses.');

        $bayar->update([
            'dibayar_pada' => now(),
            'nomor_bukti' => 'TRF-'.strtoupper(Str::random(8)),
            'catatan' => 'Simulasi transfer oleh pelanggan',
        ]);

        return back()->with('sukses', 'Bukti pembayaran simulasi terkirim. Admin akan memverifikasi pembayaran Anda.');
    }

    public function batal(Request $request, string $nomor)
    {
        $pesanan = $this->milikSaya($nomor);
        if (! $pesanan->bisaDibatalkanPelanggan()) {
            return back()->with('error', 'Pesanan yang sudah diproses tidak dapat dibatalkan. Silakan hubungi admin.');
        }
        PesananService::ubahStatus($pesanan, 'dibatalkan', 'Dibatalkan oleh pelanggan'.($request->alasan ? ': '.$request->alasan : ''));

        return back()->with('sukses', 'Pesanan berhasil dibatalkan dan stok telah dikembalikan.');
    }

    public function terima(string $nomor)
    {
        $pesanan = $this->milikSaya($nomor);
        abort_unless(in_array($pesanan->status, ['dikirim', 'siap']), 422);
        PesananService::ubahStatus($pesanan, 'selesai', 'Pesanan dikonfirmasi diterima oleh pelanggan');

        return back()->with('sukses', 'Terima kasih! Pesanan ditandai selesai.');
    }
}
