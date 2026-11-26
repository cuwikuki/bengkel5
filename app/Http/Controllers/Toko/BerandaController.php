<?php

namespace App\Http\Controllers\Toko;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Jasa;
use App\Models\Kategori;
use App\Models\Montir;
use App\Models\Pesanan;
use App\Models\Produk;

class BerandaController extends Controller
{
    public function index()
    {
        $kategori = Kategori::withCount(['produk' => fn ($q) => $q->aktif()])->orderByDesc('produk_count')->get();
        $denganRelasi = ['kategori', 'gambarUtama'];

        $terbaru = Produk::aktif()->with($denganRelasi)->latest()->take(8)->get();
        $terlaris = Produk::aktif()->with($denganRelasi)
            ->withSum(['itemPesanan as terjual' => fn ($q) => $q->whereHas('pesanan', fn ($p) => $p->where('status', '!=', 'dibatalkan'))], 'jumlah')
            ->orderByDesc('terjual')->take(8)->get();

        // B5: rekomendasi sesuai kendaraan pelanggan
        $kendaraan = auth()->check() ? auth()->user()->kendaraan()->first() : null;
        $rekomendasi = collect();
        if ($kendaraan) {
            $rekomendasi = Produk::aktif()->with($denganRelasi)
                ->where(fn ($q) => $q->where('kompatibilitas', 'like', "%{$kendaraan->model}%")->orWhere('kompatibilitas', 'like', '%Universal%'))
                ->inRandomOrder()->take(4)->get();
        }

        $jasaPopuler = Jasa::where('tersedia', true)->with('kategori')->take(4)->get();

        $statistik = [
            'produk' => Produk::aktif()->count(),
            'montir' => Montir::where('aktif', true)->count(),
            'selesai' => Booking::where('status', 'selesai')->count() + Pesanan::where('status', 'selesai')->count(),
        ];

        return view('toko.beranda', compact('kategori', 'terbaru', 'terlaris', 'rekomendasi', 'kendaraan', 'jasaPopuler', 'statistik'));
    }
}
