<?php

namespace App\Http\Controllers\Toko;

use App\Http\Controllers\Controller;
use App\Models\Produk;

class BandingkanController extends Controller
{
    public const MAKS = 3;

    public function index()
    {
        $ids = session('bandingkan', []);
        $produk = Produk::with(['kategori', 'gambarUtama'])->whereIn('id', $ids)->get()
            ->sortBy(fn ($p) => array_search($p->id, $ids))->values();

        // Kumpulkan semua label spesifikasi agar baris tabel sejajar
        $labelSpek = $produk->flatMap(fn ($p) => collect($p->daftar_spesifikasi)->pluck('label'))->filter()->unique()->values();
        $termurah = $produk->min('harga');

        return view('toko.bandingkan', compact('produk', 'labelSpek', 'termurah'));
    }

    public function tambah(Produk $produk)
    {
        $ids = session('bandingkan', []);
        if (in_array($produk->id, $ids)) {
            return back()->with('sukses', "<b>{$produk->nama}</b> sudah ada di daftar bandingkan.");
        }
        if (count($ids) >= self::MAKS) {
            return back()->with('error', 'Maksimal '.self::MAKS.' produk dapat dibandingkan. Hapus salah satu terlebih dahulu.');
        }
        $ids[] = $produk->id;
        session(['bandingkan' => $ids]);

        return back()->with('sukses', "<b>{$produk->nama}</b> ditambahkan ke perbandingan. <a href='".route('bandingkan.index')."' class='fw-bold text-red'>Lihat perbandingan →</a>");
    }

    public function hapus(Produk $produk)
    {
        session(['bandingkan' => array_values(array_diff(session('bandingkan', []), [$produk->id]))]);

        return back();
    }
}
