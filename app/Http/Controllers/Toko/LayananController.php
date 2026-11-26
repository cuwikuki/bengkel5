<?php

namespace App\Http\Controllers\Toko;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\KategoriJasa;
use App\Models\Pesanan;
use App\Services\JadwalService;
use Illuminate\Http\Request;

class LayananController extends Controller
{
    public function index()
    {
        $kategoriJasa = KategoriJasa::with(['jasa' => fn ($q) => $q->where('tersedia', true)->orderBy('nama')])->orderBy('nama')->get();
        $montir = JadwalService::bebanMontir(now());

        return view('toko.layanan', compact('kategoriJasa', 'montir'));
    }

    /**
     * Lacak status cepat dari nomor pesanan/booking.
     * Demi privasi, detail lengkap hanya untuk pemilik; publik hanya melihat status ringkas.
     */
    public function cekStatus(Request $request)
    {
        $nomor = strtoupper(trim((string) $request->nomor));
        $pesanan = $nomor ? Pesanan::where('nomor_pesanan', $nomor)->first() : null;
        $booking = $nomor && ! $pesanan ? Booking::with('montir')->where('nomor_booking', $nomor)->first() : null;

        return view('toko.cek-status', compact('nomor', 'pesanan', 'booking'));
    }
}
