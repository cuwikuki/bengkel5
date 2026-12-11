<?php

namespace Database\Seeders;

use App\Models\DetailPenerimaanBarang;
use App\Models\Pemasok;
use App\Models\PenerimaanBarang;
use App\Models\Produk;
use App\Models\User;
use App\Services\StokService;
use Illuminate\Database\Seeder;

class PenerimaanBarangSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::where('email', 'admin@rifki.test')->firstOrFail();
        $pemasok = Pemasok::orderBy('id')->get();
        $produk = Produk::orderBy('id')->get();

        // [berapa hari lalu, urutan pemasok, urutan produk yang diterima]
        $daftarPenerimaan = [
            [20, 0, [0, 1, 4, 5]],
            [12, 1, [6, 7, 8]],
            [5, 2, [1, 2, 3, 26]],
        ];

        foreach ($daftarPenerimaan as $n => [$hari, $urutanPemasok, $urutanProduk]) {
            $penerimaan = PenerimaanBarang::create([
                'pemasok_id' => $pemasok[$urutanPemasok]->id,
                'tanggal_terima' => now()->subDays($hari)->toDateString(),
                'nomor_nota' => 'NOTA/'.now()->subDays($hari)->format('ymd').'/'.(101 + $n),
                'catatan' => 'Barang diterima via ekspedisi, dicek sesuai nota.',
                'dibuat_oleh' => $admin->id,
                'created_at' => now()->subDays($hari),
            ]);

            foreach ($urutanProduk as $x) {
                $jumlah = [6, 10, 4, 8][$x % 4];

                DetailPenerimaanBarang::create([
                    'penerimaan_barang_id' => $penerimaan->id,
                    'produk_id' => $produk[$x]->id,
                    'jumlah' => $jumlah,
                    'harga_modal' => $produk[$x]->harga_modal,
                    'catatan_pemeriksaan' => 'Sesuai',
                ]);

                $mutasi = StokService::ubah($produk[$x], $jumlah, 'masuk', $penerimaan, "Penerimaan {$penerimaan->nomor_nota}");
                $mutasi->forceFill(['created_at' => now()->subDays($hari), 'dibuat_oleh' => $admin->id])->save();
            }
        }
    }
}
