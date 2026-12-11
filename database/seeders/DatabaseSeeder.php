<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Angka acak dibuat tetap supaya data demo konsisten
        mt_srand(2611);

        // Urutan penting: seeder di bawah memakai data dari seeder di atasnya
        $this->call([
            PengaturanBisnisSeeder::class,
            PenggunaSeeder::class,
            KendaraanSeeder::class,
            KategoriSeeder::class,
            ProdukSeeder::class,
            PemasokSeeder::class,
            PenerimaanBarangSeeder::class,
            MontirSeeder::class,
            KategoriJasaSeeder::class,
            JasaSeeder::class,
            PesananSeeder::class,
            BookingSeeder::class,
            LogAktivitasSeeder::class,
            PenyesuaianStokSeeder::class,
        ]);
    }
}
