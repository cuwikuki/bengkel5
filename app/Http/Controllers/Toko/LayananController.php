<?php

namespace App\Http\Controllers\Toko;

use App\Http\Controllers\Controller;
use App\Models\KategoriJasa;
use App\Services\JadwalService;

class LayananController extends Controller
{
    public function index()
    {
        $kategoriJasa = KategoriJasa::with(['jasa' => fn ($q) => $q->where('tersedia', true)->orderBy('nama')])->orderBy('nama')->get();
        $montir = JadwalService::bebanMontir(now());

        return view('toko.layanan', compact('kategoriJasa', 'montir'));
    }
}
