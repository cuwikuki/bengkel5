<?php

namespace App\Http\Controllers\Toko;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Pesanan;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;

class RiwayatController extends Controller
{
    private const PER_HALAMAN = 6;

    /** Riwayat pemesanan: pesanan produk dan booking pemasangan dalam satu daftar. */
    public function index(Request $request)
    {
        $jenis = in_array($request->query('jenis'), ['pesanan', 'booking']) ? $request->query('jenis') : null;

        $pesanan = Pesanan::where('pengguna_id', auth()->id())->with('item')->get();
        $booking = Booking::where('pengguna_id', auth()->id())->with(['jasa', 'montir'])->get();

        $semua = match ($jenis) {
            'pesanan' => $pesanan->toBase(),
            'booking' => $booking->toBase(),
            default => $pesanan->toBase()->concat($booking),
        };
        $semua = $semua->sortByDesc('created_at')->values();

        $halaman = LengthAwarePaginator::resolveCurrentPage();
        $riwayat = new LengthAwarePaginator(
            $semua->forPage($halaman, self::PER_HALAMAN),
            $semua->count(),
            self::PER_HALAMAN,
            $halaman,
            ['path' => $request->url(), 'query' => $request->query()],
        );

        $jumlah = [
            'semua' => $pesanan->count() + $booking->count(),
            'pesanan' => $pesanan->count(),
            'booking' => $booking->count(),
        ];

        return view('toko.akun.riwayat', compact('riwayat', 'jenis', 'jumlah'));
    }
}
