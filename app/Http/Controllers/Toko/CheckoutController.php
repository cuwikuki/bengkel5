<?php

namespace App\Http\Controllers\Toko;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Jasa;
use App\Models\JasaBooking;
use App\Models\Keranjang;
use App\Models\ItemPesanan;
use App\Models\Montir;
use App\Models\Pembayaran;
use App\Models\Pesanan;
use App\Models\RiwayatStatusBooking;
use App\Models\RiwayatStatusPesanan;
use App\Services\JadwalService;
use App\Services\Nomor;
use App\Services\StokService;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class CheckoutController extends Controller
{
    private function itemKeranjang()
    {
        $keranjang = Keranjang::firstOrCreate(['pengguna_id' => auth()->id()]);

        return $keranjang->item()->with(['produk.kategori', 'produk.gambarUtama'])->get()->filter(fn ($i) => $i->produk);
    }

    public function index()
    {
        $item = $this->itemKeranjang();
        if ($item->isEmpty()) {
            return redirect()->route('keranjang.index')->with('error', 'Keranjang Anda masih kosong.');
        }

        $user = auth()->user();
        $kendaraan = $user->kendaraan;
        $jasa = Jasa::where('tersedia', true)->with('kategori')->orderBy('kategori_jasa_id')->get();
        $montir = JadwalService::bebanMontir(now());
        $subtotal = $item->sum(fn ($i) => $i->jumlah * $i->produk->harga);

        return view('toko.checkout', compact('item', 'user', 'kendaraan', 'jasa', 'montir', 'subtotal'));
    }

    public function store(Request $request)
    {
        $item = $this->itemKeranjang();
        if ($item->isEmpty()) {
            return redirect()->route('keranjang.index');
        }

        $data = $request->validate([
            'nama_pembeli' => ['required', 'string', 'max:100'],
            'telepon' => ['required', 'string', 'max:20'],
            'metode_pemasangan' => ['required', Rule::in(['pasang_sendiri', 'jasa_montir'])],
            'metode_pengiriman' => ['required_if:metode_pemasangan,pasang_sendiri', Rule::in(array_keys(Pesanan::PENGIRIMAN))],
            'alamat_pengiriman' => ['nullable', 'required_if:metode_pengiriman,antar_toko,ekspedisi', 'string', 'max:500'],
            'metode_bayar' => ['required', Rule::in(['simulasi_transfer', 'bayar_di_bengkel'])],
            'jasa' => ['nullable', 'array'],
            'jasa.*' => ['exists:jasa,id'],
            'kendaraan_id' => ['nullable', Rule::exists('kendaraan', 'id')->where('pengguna_id', auth()->id())],
            'montir_id' => ['nullable', 'exists:montir,id'],
            'tanggal' => ['required_if:metode_pemasangan,jasa_montir', 'nullable', 'date', 'after_or_equal:today'],
            'jam' => ['required_if:metode_pemasangan,jasa_montir', 'nullable', 'date_format:H:i'],
            'catatan' => ['nullable', 'string', 'max:500'],
        ]);

        $pasangMontir = $data['metode_pemasangan'] === 'jasa_montir';
        $pengiriman = $pasangMontir ? 'ambil_di_toko' : $data['metode_pengiriman'];
        $ongkir = match ($pengiriman) {
            'antar_toko' => (float) pengaturan('ongkir_antar_toko', 15000),
            'ekspedisi' => (float) pengaturan('ongkir_ekspedisi', 25000),
            default => 0,
        };

        $jasaDipilih = $pasangMontir ? Jasa::whereIn('id', $data['jasa'] ?? [])->where('tersedia', true)->get() : collect();
        $subtotalJasa = (float) $jasaDipilih->sum('harga');
        // Pemasangan produknya sendiri gratis; jasa tambahan menambah waktu pengerjaan
        $durasi = JasaBooking::DURASI_PEMASANGAN_PRODUK + (int) $jasaDipilih->sum('durasi_menit');
        $perluKonfirmasi = $jasaDipilih->contains(fn ($j) => $j->perlu_konfirmasi_harga || $j->harga === null);

        $mulai = null;
        if ($pasangMontir) {
            $mulai = Carbon::parse($data['tanggal'].' '.$data['jam']);
            if (! JadwalService::slotTersedia($mulai, $durasi, $data['montir_id'] ?? null)) {
                throw ValidationException::withMessages(['jam' => 'Slot jadwal yang dipilih sudah terisi. Silakan pilih jam lain.']);
            }
        }

        $pesanan = DB::transaction(function () use ($data, $item, $pasangMontir, $pengiriman, $ongkir, $jasaDipilih, $subtotalJasa, $durasi, $perluKonfirmasi, $mulai) {
            $subtotalProduk = $item->sum(fn ($i) => $i->jumlah * $i->produk->harga);

            $pesanan = Pesanan::create([
                'nomor_pesanan' => Nomor::buat('RV', 'pesanan', 'nomor_pesanan'),
                'pengguna_id' => auth()->id(),
                'sumber' => 'online',
                'nama_pembeli' => $data['nama_pembeli'],
                'metode_pemasangan' => $data['metode_pemasangan'],
                'metode_pengiriman' => $pengiriman,
                'alamat_pengiriman' => $pengiriman === 'ambil_di_toko' ? null : $data['alamat_pengiriman'],
                'subtotal_produk' => $subtotalProduk,
                'subtotal_jasa' => $subtotalJasa,
                'ongkir' => $ongkir,
                'total_bayar' => $subtotalProduk + $subtotalJasa + $ongkir,
                'status_pembayaran' => 'menunggu',
                'status' => 'menunggu_pembayaran',
                'catatan' => trim(($data['catatan'] ?? '')."\nTelp: ".$data['telepon']),
            ]);

            foreach ($item as $i) {
                ItemPesanan::create([
                    'pesanan_id' => $pesanan->id,
                    'produk_id' => $i->produk_id,
                    'nama_produk' => $i->produk->nama,
                    'harga_satuan' => $i->produk->harga,
                    'jumlah' => $i->jumlah,
                    'subtotal' => $i->jumlah * $i->produk->harga,
                ]);

                // Stok langsung dipesan (dikurangi) agar tidak terjual ganda; sisa pre-order tidak memotong stok
                $potong = $i->produk->bisa_preorder ? min($i->jumlah, $i->produk->stok) : $i->jumlah;
                if ($potong > 0) {
                    StokService::ubah($i->produk, -$potong, 'pesanan', $pesanan, "Pesanan online {$pesanan->nomor_pesanan}");
                }
            }
            $pesanan->update(['stok_sudah_dikurangi' => true]);

            RiwayatStatusPesanan::create([
                'pesanan_id' => $pesanan->id, 'status_awal' => null, 'status_akhir' => 'menunggu_pembayaran',
                'catatan' => 'Pesanan dibuat oleh pelanggan', 'diubah_oleh' => auth()->id(),
            ]);

            Pembayaran::create([
                'pesanan_id' => $pesanan->id,
                'metode' => $data['metode_bayar'],
                'jumlah' => $pesanan->total_bayar,
                'status' => 'menunggu',
            ]);

            if ($pasangMontir) {
                $booking = Booking::create([
                    'nomor_booking' => Nomor::buat('BK', 'booking', 'nomor_booking'),
                    'pengguna_id' => auth()->id(),
                    'pesanan_id' => $pesanan->id,
                    'jenis' => 'bersama_pesanan',
                    'kendaraan_id' => $data['kendaraan_id'] ?? null,
                    'jadwal_mulai' => $mulai,
                    'jadwal_selesai' => $mulai->copy()->addMinutes($durasi),
                    'montir_id' => $data['montir_id'] ?? null,
                    'status' => $perluKonfirmasi ? 'menunggu_konfirmasi' : 'diajukan',
                    'total_harga_jasa' => $subtotalJasa,
                    'perlu_konfirmasi_harga' => $perluKonfirmasi,
                ]);
                JasaBooking::create([
                    'booking_id' => $booking->id, 'jasa_id' => null, 'nama_jasa' => JasaBooking::PEMASANGAN_PRODUK,
                    'harga' => 0, 'durasi_menit' => JasaBooking::DURASI_PEMASANGAN_PRODUK,
                ]);
                foreach ($jasaDipilih as $j) {
                    JasaBooking::create([
                        'booking_id' => $booking->id, 'jasa_id' => $j->id, 'nama_jasa' => $j->nama,
                        'harga' => $j->harga ?? 0, 'durasi_menit' => $j->durasi_menit,
                    ]);
                }
                RiwayatStatusBooking::create([
                    'booking_id' => $booking->id, 'status_awal' => null, 'status_akhir' => $booking->status,
                    'catatan' => 'Booking pemasangan dibuat bersama pesanan '.$pesanan->nomor_pesanan, 'diubah_oleh' => auth()->id(),
                ]);
            }

            Keranjang::where('pengguna_id', auth()->id())->first()?->item()->delete();

            return $pesanan;
        });

        return redirect()->route('akun.pesanan.show', $pesanan->nomor_pesanan)
            ->with('sukses', "Pesanan <b>{$pesanan->nomor_pesanan}</b> berhasil dibuat. Stok barang sudah kami amankan untuk Anda.");
    }
}
