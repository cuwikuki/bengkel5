<?php

namespace App\Services;

use App\Models\MutasiStok;
use App\Models\Pesanan;
use App\Models\Produk;
use App\Models\RiwayatStatusPesanan;

class PesananService
{
    public static function ubahStatus(Pesanan $pesanan, string $statusBaru, ?string $catatan = null): void
    {
        $lama = $pesanan->status;
        if ($lama === $statusBaru && ! $catatan) {
            return;
        }

        if ($statusBaru === 'dibatalkan' && $lama !== 'dibatalkan') {
            self::kembalikanStok($pesanan);
            if ($pesanan->booking && in_array($pesanan->booking->status, \App\Models\Booking::STATUS_AKTIF)) {
                BookingService::ubahStatus($pesanan->booking, 'dibatalkan', 'Ikut dibatalkan karena pesanan dibatalkan');
            }
            $bayar = $pesanan->pembayaran;
            if ($bayar && $bayar->status === 'menunggu') {
                $bayar->update(['status' => 'gagal', 'catatan' => 'Pesanan dibatalkan']);
            }
            if ($pesanan->status_pembayaran === 'menunggu') {
                $pesanan->status_pembayaran = 'gagal';
            }
        }

        $pesanan->update(['status' => $statusBaru]);
        RiwayatStatusPesanan::create([
            'pesanan_id' => $pesanan->id,
            'status_awal' => $lama,
            'status_akhir' => $statusBaru,
            'catatan' => $catatan,
            'diubah_oleh' => auth()->id(),
        ]);
    }

    /** Kembalikan stok persis sebesar yang pernah dikurangi untuk pesanan ini */
    public static function kembalikanStok(Pesanan $pesanan): void
    {
        if (! $pesanan->stok_sudah_dikurangi) {
            return;
        }
        $mutasi = MutasiStok::where('referensi_type', Pesanan::class)->where('referensi_id', $pesanan->id)
            ->selectRaw('produk_id, SUM(jumlah) as total')->groupBy('produk_id')->get();

        foreach ($mutasi as $m) {
            if ((int) $m->total < 0) {
                $produk = Produk::withTrashed()->find($m->produk_id);
                StokService::ubah($produk, abs((int) $m->total), 'pembatalan', $pesanan, "Pembatalan {$pesanan->nomor_pesanan}");
            }
        }
        $pesanan->update(['stok_sudah_dikurangi' => false]);
    }
}
