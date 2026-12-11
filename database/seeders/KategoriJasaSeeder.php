<?php

namespace Database\Seeders;

use App\Models\KategoriJasa;
use Illuminate\Database\Seeder;

class KategoriJasaSeeder extends Seeder
{
    public function run(): void
    {
        $daftarKategori = [
            'Pemasangan Kelistrikan & Lampu',
            'Pemasangan Audio & Multimedia',
            'Body, Interior & Kaca Film',
            'Variasi Motor & Velg',
        ];

        foreach ($daftarKategori as $nama) {
            KategoriJasa::create(['nama' => $nama]);
        }
    }
}
