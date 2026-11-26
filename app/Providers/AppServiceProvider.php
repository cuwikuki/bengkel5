<?php

namespace App\Providers;

use App\Models\Booking;
use App\Models\Kategori;
use App\Models\Pembayaran;
use App\Models\Pesanan;
use App\Models\Produk;
use Carbon\Carbon;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        Paginator::useBootstrapFive();
        Carbon::setLocale('id');
        setlocale(LC_TIME, 'id_ID.UTF-8', 'id_ID', 'id');

        // Data bersama untuk layout toko (header kategori, badge keranjang & bandingkan)
        View::composer('layouts.toko', function ($view) {
            $user = auth()->user();
            $view->with([
                'menuKategori' => Schema::hasTable('kategori') ? Kategori::orderBy('nama')->get() : collect(),
                'jumlahKeranjang' => $user && ! $user->isStaf() ? $user->jumlahItemKeranjang() : 0,
                'jumlahBandingkan' => count(session('bandingkan', [])),
            ]);
        });

        // Data bersama untuk layout admin (lonceng stok menipis & antrean tugas)
        View::composer('layouts.admin', function ($view) {
            $view->with([
                'notifStokMenipis' => Produk::aktif()->whereColumn('stok', '<=', 'stok_minimum')->orderBy('stok')->take(6)->get(),
                'notifJumlahStokMenipis' => Produk::aktif()->whereColumn('stok', '<=', 'stok_minimum')->count(),
                'notifBookingBaru' => Booking::whereIn('status', ['diajukan', 'menunggu_konfirmasi'])->count(),
                'notifPembayaran' => Pembayaran::where('status', 'menunggu')->whereNotNull('dibayar_pada')->count(),
                'notifPesananBaru' => Pesanan::whereIn('status', ['pembayaran_dikonfirmasi', 'diproses'])->count(),
            ]);
        });
    }
}
