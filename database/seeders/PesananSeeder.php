<?php

namespace Database\Seeders;

use App\Models\ItemPesanan;
use App\Models\Pembayaran;
use App\Models\Pesanan;
use App\Models\Produk;
use App\Models\RiwayatStatusPesanan;
use App\Models\User;
use App\Services\StokService;
use Carbon\Carbon;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class PesananSeeder extends Seeder
{
    private User $admin;

    private int $urutPesanan = 0;

    public function run(): void
    {
        $this->admin = User::where('email', 'admin@rifki.test')->firstOrFail();

        $this->buatRiwayatPenjualan();
        $this->buatPesananBerjalan();
    }

    /** Transaksi selesai selama 30 hari terakhir. */
    private function buatRiwayatPenjualan(): void
    {
        $produk = Produk::orderBy('id')->get();
        $pelanggan = $this->daftarPelanggan();
        $umum = User::where('email', 'umum@rifki.test')->firstOrFail();

        $produkLaris = [0, 1, 5, 6, 8, 11, 14, 19, 20, 23, 26, 27, 28, 29];

        for ($hari = 29; $hari >= 1; $hari--) {
            $jumlahTransaksi = mt_rand(1, 3);

            for ($t = 0; $t < $jumlahTransaksi; $t++) {
                $waktu = now()->subDays($hari)->setTime(mt_rand(8, 16), mt_rand(0, 59));

                $items = [];
                foreach ((array) array_rand(array_flip($produkLaris), mt_rand(1, 2)) as $x) {
                    $items[] = [$produk[$x], mt_rand(1, 2)];
                }

                if (mt_rand(0, 1) === 1) {
                    $this->buatPesanan($umum, $items, $waktu, 'selesai', 'kasir', ['nama_pembeli' => 'Pelanggan Umum']);
                } else {
                    $pembeli = $pelanggan->random();
                    $pengiriman = ['ambil_di_toko', 'antar_toko', 'ekspedisi'][mt_rand(0, 2)];
                    $this->buatPesanan($pembeli, $items, $waktu, 'selesai', 'online', ['metode_pengiriman' => $pengiriman]);
                }
            }
        }
    }

    /** Pesanan yang belum selesai, untuk demo pelacakan status. */
    private function buatPesananBerjalan(): void
    {
        $produk = Produk::orderBy('id')->get();
        $pelanggan = $this->daftarPelanggan();
        $dimas = User::where('email', 'pelanggan@rifki.test')->firstOrFail();

        $this->buatPesanan($dimas, [[$produk[1], 1], [$produk[22], 1]], now()->subDays(2)->setTime(10, 15), 'dikirim', 'online', [
            'metode_pengiriman' => 'ekspedisi',
            'alamat_pengiriman' => $dimas->alamat,
            'kurir' => 'JNE REG',
            'nomor_resi' => 'JNE0102938475',
        ]);

        $this->buatPesanan($dimas, [[$produk[8], 1]], now()->subDay()->setTime(14, 5), 'diproses', 'online', [
            'metode_pengiriman' => 'antar_toko',
            'alamat_pengiriman' => $dimas->alamat,
        ]);

        $this->buatPesanan($pelanggan[2], [[$produk[6], 1]], now()->subHours(20), 'pembayaran_dikonfirmasi', 'online', ['metode_pengiriman' => 'ambil_di_toko']);

        $menunggu = $this->buatPesanan($pelanggan[3], [[$produk[26], 1]], now()->subHours(5), 'menunggu_pembayaran', 'online', ['metode_pengiriman' => 'ambil_di_toko']);
        $menunggu->pembayaran->update(['dibayar_pada' => now()->subHours(4), 'nomor_bukti' => 'TRF-'.strtoupper(Str::random(8))]);

        $this->buatPesanan($pelanggan[4], [[$produk[11], 2]], now()->subDays(3), 'dibatalkan');
    }

    private function daftarPelanggan()
    {
        return User::where('peran', 'pelanggan')
            ->where('email', '!=', 'umum@rifki.test')
            ->orderBy('id')
            ->get();
    }

    private function buatPesanan(User $pembeli, array $items, Carbon $waktu, string $status, string $sumber = 'online', array $tambahan = []): Pesanan
    {
        $this->urutPesanan++;

        $prefix = $sumber === 'kasir' ? 'KS' : 'RV';
        $subtotal = collect($items)->sum(fn ($item) => $item[0]->harga * $item[1]);
        $ongkir = match ($tambahan['metode_pengiriman'] ?? 'ambil_di_toko') {
            'ekspedisi' => 25000,
            'antar_toko' => 15000,
            default => 0,
        };
        $lunas = ! in_array($status, ['menunggu_pembayaran', 'dibatalkan']);

        $pesanan = Pesanan::create(array_merge([
            'nomor_pesanan' => $prefix.'-'.$waktu->format('ym').'-'.str_pad((string) $this->urutPesanan, 4, '0', STR_PAD_LEFT),
            'pengguna_id' => $pembeli->id,
            'sumber' => $sumber,
            'nama_pembeli' => $pembeli->name,
            'subtotal_produk' => $subtotal,
            'ongkir' => $ongkir,
            'total_bayar' => $subtotal + $ongkir,
            'status_pembayaran' => $lunas ? 'lunas' : ($status === 'dibatalkan' ? 'gagal' : 'menunggu'),
            'status' => $status,
            'stok_sudah_dikurangi' => $status !== 'dibatalkan',
            'created_at' => $waktu,
            'updated_at' => $waktu,
        ], $tambahan));

        $this->buatItem($pesanan, $items, $waktu);
        $this->buatPembayaran($pesanan, $lunas, $waktu);
        $this->buatRiwayatStatus($pesanan, $pembeli, $waktu);

        return $pesanan;
    }

    private function buatItem(Pesanan $pesanan, array $items, Carbon $waktu): void
    {
        $kasir = $pesanan->sumber === 'kasir';

        foreach ($items as [$produk, $jumlah]) {
            ItemPesanan::create([
                'pesanan_id' => $pesanan->id,
                'produk_id' => $produk->id,
                'nama_produk' => $produk->nama,
                'harga_satuan' => $produk->harga,
                'jumlah' => $jumlah,
                'subtotal' => $produk->harga * $jumlah,
                'created_at' => $waktu,
            ]);

            if ($pesanan->status === 'dibatalkan') {
                continue;
            }

            $catatan = ($kasir ? 'Penjualan kasir ' : 'Pesanan online ').$pesanan->nomor_pesanan;
            $mutasi = StokService::ubah($produk, -$jumlah, $kasir ? 'keluar' : 'pesanan', $pesanan, $catatan, true);
            $mutasi->forceFill(['created_at' => $waktu, 'dibuat_oleh' => $kasir ? $this->admin->id : null])->save();
        }
    }

    private function buatPembayaran(Pesanan $pesanan, bool $lunas, Carbon $waktu): void
    {
        Pembayaran::create([
            'pesanan_id' => $pesanan->id,
            'metode' => $pesanan->sumber === 'kasir' ? 'tunai' : 'simulasi_transfer',
            'jumlah' => $pesanan->total_bayar,
            'status' => $pesanan->status_pembayaran,
            'nomor_bukti' => $lunas ? 'TRF-'.strtoupper(Str::random(8)) : null,
            'dibayar_pada' => $lunas ? $waktu->copy()->addMinutes(20) : null,
            'diverifikasi_oleh' => $lunas ? $this->admin->id : null,
            'diverifikasi_pada' => $lunas ? $waktu->copy()->addHour() : null,
            'created_at' => $waktu,
        ]);
    }

    private function buatRiwayatStatus(Pesanan $pesanan, User $pembeli, Carbon $waktu): void
    {
        $kasir = $pesanan->sumber === 'kasir';
        $awal = ['menunggu_pembayaran', 'pembayaran_dikonfirmasi', 'diproses'];

        $alur = match (true) {
            $kasir => ['selesai'],
            $pesanan->status === 'dibatalkan' => ['menunggu_pembayaran', 'dibatalkan'],
            $pesanan->status === 'menunggu_pembayaran' => ['menunggu_pembayaran'],
            $pesanan->status === 'pembayaran_dikonfirmasi' => ['menunggu_pembayaran', 'pembayaran_dikonfirmasi'],
            $pesanan->status === 'diproses' => $awal,
            $pesanan->status === 'dikirim' => [...$awal, 'dikirim'],
            // selesai: barang diambil di toko atau dikirim dulu
            default => [...$awal, ($pesanan->metode_pengiriman ?? 'ambil_di_toko') === 'ambil_di_toko' ? 'siap' : 'dikirim', 'selesai'],
        };

        $sebelum = null;
        foreach ($alur as $i => $status) {
            RiwayatStatusPesanan::create([
                'pesanan_id' => $pesanan->id,
                'status_awal' => $sebelum,
                'status_akhir' => $status,
                'catatan' => $i === 0 ? ($kasir ? 'Transaksi kasir' : 'Pesanan dibuat') : null,
                'diubah_oleh' => $i === 0 ? $pembeli->id : $this->admin->id,
                'created_at' => $waktu->copy()->addHours($i * 3),
                'updated_at' => $waktu->copy()->addHours($i * 3),
            ]);
            $sebelum = $status;
        }
    }
}
