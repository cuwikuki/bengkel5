<?php

namespace Database\Seeders;

use App\Models\Produk;
use App\Models\User;
use App\Services\StokService;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

/**
 * Dijalankan paling akhir: menyamakan stok dengan angka di ProdukSeeder setelah
 * dikurangi pesanan, agar ada produk yang menipis, pre-order, dan habis.
 */
class PenyesuaianStokSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::where('email', 'admin@rifki.test')->firstOrFail();

        foreach (ProdukSeeder::PRODUK as $data) {
            [$nama, $targetStok] = [$data[1], $data[6]];

            $produk = Produk::where('slug', Str::slug($nama))->firstOrFail();
            $selisih = $targetStok - $produk->stok;

            if ($selisih === 0) {
                continue;
            }

            $mutasi = StokService::ubah($produk, $selisih, 'penyesuaian', null, 'Penyesuaian hasil stock opname', true);
            $mutasi->forceFill(['created_at' => now()->subHours(mt_rand(2, 48)), 'dibuat_oleh' => $admin->id])->save();
        }
    }
}
