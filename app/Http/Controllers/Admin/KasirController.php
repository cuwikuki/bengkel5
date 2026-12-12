<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ItemPesanan;
use App\Models\Kategori;
use App\Models\Pembayaran;
use App\Models\Pesanan;
use App\Models\Produk;
use App\Models\RiwayatStatusPesanan;
use App\Models\User;
use App\Services\Aktivitas;
use App\Services\Nomor;
use App\Services\StokService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

/** A1: pencatatan penjualan kasir yang langsung memotong stok */
class KasirController extends Controller
{
    public function index()
    {
        $produk = Produk::aktif()->with(['kategori', 'gambarUtama'])->orderBy('nama')->get();
        $kategori = Kategori::orderBy('nama')->get();
        $struk = session('struk') ? Pesanan::with(['item', 'pembayaran'])->find(session('struk')) : null;
        $hariIni = Pesanan::where('sumber', 'kasir')->whereDate('created_at', today());
        $ringkas = ['jumlah' => (clone $hariIni)->count(), 'total' => (float) (clone $hariIni)->sum('total_bayar')];
        $riwayat = Pesanan::where('sumber', 'kasir')->with('item')->latest()->take(5)->get();

        return view('admin.kasir', compact('produk', 'kategori', 'struk', 'ringkas', 'riwayat'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'item' => ['required', 'array', 'min:1'],
            'item.*' => ['integer', 'min:1'],
            'email_pelanggan' => ['nullable', 'email', 'max:150'],
            'metode' => ['required', Rule::in(['tunai', 'transfer', 'qris'])],
            'dibayar' => ['nullable', 'numeric', 'min:0'],
        ], [], ['item' => 'keranjang kasir', 'email_pelanggan' => 'email pelanggan']);

        // Email yang diisi harus milik pelanggan, supaya transaksi masuk ke riwayat pesanannya
        $email = strtolower($data['email_pelanggan'] ?? '');
        $pelanggan = $email ? User::where('peran', 'pelanggan')->where('aktif', true)->whereRaw('lower(email) = ?', [$email])->first() : null;
        if ($email && ! $pelanggan) {
            return back()->withInput()->with('error', 'Email '.e($email).' tidak terdaftar sebagai pelanggan. Periksa lagi, atau kosongkan untuk Pelanggan Umum.');
        }

        $produk = Produk::aktif()->whereIn('id', array_keys($data['item']))->get()->keyBy('id');
        $total = $produk->sum(fn ($p) => $p->harga * $data['item'][$p->id]);
        if ($data['metode'] === 'tunai' && ($data['dibayar'] ?? 0) < $total) {
            return back()->withInput()->with('error', 'Uang yang diterima kurang dari total belanja ('.rupiah($total).').');
        }

        $pesanan = DB::transaction(function () use ($data, $produk, $total, $pelanggan) {
            $pembeli = $pelanggan ?? User::withTrashed()->firstOrCreate(['email' => 'umum@rifki.test'], ['name' => 'Pelanggan Umum (Kasir)', 'password' => Str::random(24), 'peran' => 'pelanggan', 'aktif' => false]);
            $pesanan = Pesanan::create([
                'nomor_pesanan' => Nomor::buat('KS', 'pesanan', 'nomor_pesanan'),
                'pengguna_id' => $pembeli->id,
                'sumber' => 'kasir',
                'nama_pembeli' => $pelanggan?->name ?? 'Pelanggan Umum',
                'metode_pemasangan' => 'pasang_sendiri',
                'metode_pengiriman' => 'ambil_di_toko',
                'subtotal_produk' => $total,
                'total_bayar' => $total,
                'status_pembayaran' => 'lunas',
                'status' => 'selesai',
                'stok_sudah_dikurangi' => true,
            ]);
            foreach ($produk as $p) {
                $jml = (int) $data['item'][$p->id];
                ItemPesanan::create(['pesanan_id' => $pesanan->id, 'produk_id' => $p->id, 'nama_produk' => $p->nama, 'harga_satuan' => $p->harga, 'jumlah' => $jml, 'subtotal' => $p->harga * $jml]);
                StokService::ubah($p, -$jml, 'keluar', $pesanan, "Penjualan kasir {$pesanan->nomor_pesanan}");
            }
            Pembayaran::create([
                'pesanan_id' => $pesanan->id, 'metode' => $data['metode'], 'jumlah' => $total, 'status' => 'lunas',
                'dibayar_pada' => now(), 'diverifikasi_oleh' => auth()->id(), 'diverifikasi_pada' => now(),
                'catatan' => $data['metode'] === 'tunai' ? 'Diterima '.rupiah($data['dibayar']).', kembali '.rupiah($data['dibayar'] - $total) : null,
            ]);
            RiwayatStatusPesanan::create(['pesanan_id' => $pesanan->id, 'status_awal' => null, 'status_akhir' => 'selesai', 'catatan' => 'Transaksi kasir', 'diubah_oleh' => auth()->id()]);

            return $pesanan;
        });
        Aktivitas::catat('transaksi_kasir', "Transaksi kasir {$pesanan->nomor_pesanan} sebesar ".rupiah($total), $pesanan);

        return redirect()->route('admin.kasir.index')->with(['sukses' => "Transaksi <b>{$pesanan->nomor_pesanan}</b> tersimpan & stok otomatis berkurang.", 'struk' => $pesanan->id]);
    }
}
