<?php

use App\Http\Controllers\Admin;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\Toko;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Halaman Pelanggan (template Electro)
|--------------------------------------------------------------------------
*/
Route::get('/', [Toko\BerandaController::class, 'index'])->name('beranda');
Route::get('/produk', [Toko\ProdukController::class, 'index'])->name('produk.index');
Route::get('/produk/{slug}', [Toko\ProdukController::class, 'show'])->name('produk.show');
Route::get('/layanan', [Toko\LayananController::class, 'index'])->name('layanan');
// Tautan lama "Lacak Status" diarahkan ke riwayat pemesanan
Route::redirect('/cek-status', '/akun/riwayat');

// F-03 (B4) Komparasi produk — disimpan di session, boleh tanpa login
Route::get('/bandingkan', [Toko\BandingkanController::class, 'index'])->name('bandingkan.index');
Route::post('/bandingkan/{produk}', [Toko\BandingkanController::class, 'tambah'])->name('bandingkan.tambah');
Route::delete('/bandingkan/{produk}', [Toko\BandingkanController::class, 'hapus'])->name('bandingkan.hapus');

// Slot jadwal (JSON) untuk form booking & checkout
Route::get('/jadwal/slot', [Toko\BookingController::class, 'slot'])->name('jadwal.slot');

Route::middleware('guest')->group(function () {
    Route::get('/masuk', [AuthController::class, 'formMasuk'])->name('login');
    Route::post('/masuk', [AuthController::class, 'masuk']);
    Route::get('/daftar', [AuthController::class, 'formDaftar'])->name('register');
    Route::post('/daftar', [AuthController::class, 'daftar']);
});
Route::post('/keluar', [AuthController::class, 'keluar'])->middleware('auth')->name('logout');

Route::get('/booking', [Toko\BookingController::class, 'create'])->name('booking.create');

Route::middleware(['auth', 'peran:pelanggan'])->group(function () {
    Route::get('/keranjang', [Toko\KeranjangController::class, 'index'])->name('keranjang.index');
    Route::post('/keranjang', [Toko\KeranjangController::class, 'store'])->name('keranjang.store');
    Route::patch('/keranjang/{item}', [Toko\KeranjangController::class, 'update'])->name('keranjang.update');
    Route::delete('/keranjang/{item}', [Toko\KeranjangController::class, 'destroy'])->name('keranjang.destroy');

    Route::get('/checkout', [Toko\CheckoutController::class, 'index'])->name('checkout.index');
    Route::post('/checkout', [Toko\CheckoutController::class, 'store'])->name('checkout.store');

    Route::post('/booking', [Toko\BookingController::class, 'store'])->name('booking.store');

    Route::prefix('akun')->name('akun.')->group(function () {
        Route::get('/', [Toko\AkunController::class, 'index'])->name('index');
        Route::put('/', [Toko\AkunController::class, 'update'])->name('update');
        Route::put('/password', [Toko\AkunController::class, 'password'])->name('password');
        Route::get('/notifikasi', [Toko\AkunController::class, 'notifikasi'])->name('notifikasi');
        Route::get('/riwayat', [Toko\RiwayatController::class, 'index'])->name('riwayat');

        // Daftar pesanan & booking sudah digabung di riwayat; alamat lama dialihkan
        Route::redirect('/pesanan', '/akun/riwayat?jenis=pesanan');
        Route::redirect('/booking', '/akun/riwayat?jenis=booking');

        Route::get('/pesanan/{nomor}', [Toko\PesananController::class, 'show'])->name('pesanan.show');
        Route::post('/pesanan/{nomor}/bayar', [Toko\PesananController::class, 'bayar'])->name('pesanan.bayar');
        Route::post('/pesanan/{nomor}/batal', [Toko\PesananController::class, 'batal'])->name('pesanan.batal');
        Route::post('/pesanan/{nomor}/terima', [Toko\PesananController::class, 'terima'])->name('pesanan.terima');

        Route::get('/booking/{nomor}', [Toko\BookingController::class, 'show'])->name('booking.show');
        Route::post('/booking/{nomor}/batal', [Toko\BookingController::class, 'batal'])->name('booking.batal');
        Route::post('/booking/{nomor}/bayar', [Toko\BookingController::class, 'bayar'])->name('booking.bayar');

        Route::get('/kendaraan', [Toko\KendaraanController::class, 'index'])->name('kendaraan.index');
        Route::post('/kendaraan', [Toko\KendaraanController::class, 'store'])->name('kendaraan.store');
        Route::put('/kendaraan/{kendaraan}', [Toko\KendaraanController::class, 'update'])->name('kendaraan.update');
        Route::delete('/kendaraan/{kendaraan}', [Toko\KendaraanController::class, 'destroy'])->name('kendaraan.destroy');
    });
});

/*
|--------------------------------------------------------------------------
| Panel Admin & Owner (template Horizon)
| Owner: umumnya hanya membaca (R). Admin: mengelola data (CRUD) — sesuai tabel CRUD laporan.
|--------------------------------------------------------------------------
*/
Route::prefix('admin')->name('admin.')->middleware(['auth', 'peran:owner,admin'])->group(function () {
    Route::get('/', [Admin\DashboardController::class, 'index'])->name('dashboard');

    // ---------- Hanya Admin: tulis data ----------
    Route::middleware('peran:admin')->group(function () {
        Route::resource('kategori', Admin\KategoriController::class)->except(['index', 'show']);
        Route::resource('produk', Admin\ProdukController::class)->except(['index', 'show']);
        Route::delete('produk/gambar/{gambar}', [Admin\ProdukController::class, 'hapusGambar'])->name('produk.gambar.hapus');
        Route::resource('pemasok', Admin\PemasokController::class)->except(['index', 'show']);
        Route::resource('kategori-jasa', Admin\KategoriJasaController::class)->except(['index', 'show'])->parameters(['kategori-jasa' => 'kategoriJasa']);
        Route::resource('jasa', Admin\JasaController::class)->except(['index', 'show'])->parameters(['jasa' => 'jasa']);
        Route::resource('montir', Admin\MontirController::class)->except(['index', 'show'])->parameters(['montir' => 'montir']);

        Route::get('penerimaan/create', [Admin\PenerimaanController::class, 'create'])->name('penerimaan.create');
        Route::post('penerimaan', [Admin\PenerimaanController::class, 'store'])->name('penerimaan.store');
        Route::post('stok/penyesuaian', [Admin\StokController::class, 'penyesuaian'])->name('stok.penyesuaian');

        Route::get('kasir', [Admin\KasirController::class, 'index'])->name('kasir.index');
        Route::post('kasir', [Admin\KasirController::class, 'store'])->name('kasir.store');

        Route::patch('pesanan/{pesanan}/status', [Admin\PesananController::class, 'status'])->name('pesanan.status');
        Route::patch('booking/{booking}/aksi', [Admin\BookingController::class, 'aksi'])->name('booking.aksi');
        Route::patch('pembayaran/{pembayaran}', [Admin\PembayaranController::class, 'verifikasi'])->name('pembayaran.verifikasi');
    });

    // ---------- Owner & Admin: baca ----------
    Route::get('kategori', [Admin\KategoriController::class, 'index'])->name('kategori.index');
    Route::get('produk', [Admin\ProdukController::class, 'index'])->name('produk.index');
    Route::get('produk/{produk}', [Admin\ProdukController::class, 'show'])->name('produk.show');
    Route::get('pemasok', [Admin\PemasokController::class, 'index'])->name('pemasok.index');
    Route::get('kategori-jasa', [Admin\KategoriJasaController::class, 'index'])->name('kategori-jasa.index');
    Route::get('jasa', [Admin\JasaController::class, 'index'])->name('jasa.index');
    Route::get('montir', [Admin\MontirController::class, 'index'])->name('montir.index');
    Route::get('penerimaan', [Admin\PenerimaanController::class, 'index'])->name('penerimaan.index');
    Route::get('penerimaan/{penerimaan}', [Admin\PenerimaanController::class, 'show'])->name('penerimaan.show');
    Route::get('stok', [Admin\StokController::class, 'index'])->name('stok.index');
    Route::get('pesanan', [Admin\PesananController::class, 'index'])->name('pesanan.index');
    Route::get('pesanan/{pesanan}', [Admin\PesananController::class, 'show'])->name('pesanan.show');
    Route::get('booking', [Admin\BookingController::class, 'index'])->name('booking.index');
    Route::get('booking/{booking}', [Admin\BookingController::class, 'show'])->name('booking.show');
    Route::get('antrean', [Admin\BookingController::class, 'antrean'])->name('antrean');
    Route::get('pembayaran', [Admin\PembayaranController::class, 'index'])->name('pembayaran.index');
    Route::get('laporan', [Admin\LaporanController::class, 'index'])->name('laporan');
    Route::get('pengguna', [Admin\PenggunaController::class, 'index'])->name('pengguna.index');
    Route::get('pengaturan', [Admin\PengaturanController::class, 'index'])->name('pengaturan');
    Route::put('pengaturan', [Admin\PengaturanController::class, 'update'])->name('pengaturan.update');
    Route::get('log-aktivitas', [Admin\DashboardController::class, 'log'])->name('log');

    // ---------- Hanya Owner: kelola akun Admin ----------
    Route::middleware('peran:owner')->group(function () {
        Route::post('pengguna', [Admin\PenggunaController::class, 'store'])->name('pengguna.store');
        Route::put('pengguna/{pengguna}', [Admin\PenggunaController::class, 'update'])->name('pengguna.update');
        Route::delete('pengguna/{pengguna}', [Admin\PenggunaController::class, 'destroy'])->name('pengguna.destroy');
    });
});
