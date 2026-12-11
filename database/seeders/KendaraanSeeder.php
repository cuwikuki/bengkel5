<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class KendaraanSeeder extends Seeder
{
    public function run(): void
    {
        $dimas = User::where('email', 'pelanggan@rifki.test')->firstOrFail();
        $dimas->kendaraan()->create(['merek' => 'Honda', 'model' => 'Vario 160', 'tahun' => 2023, 'plat_nomor' => 'BM 3412 AJ']);
        $dimas->kendaraan()->create(['merek' => 'Toyota', 'model' => 'Avanza', 'tahun' => 2019, 'plat_nomor' => 'BM 1877 KD']);

        $daftarKendaraan = [
            ['Siti Rahmawati', 'Yamaha', 'NMAX', 2022],
            ['Budi Santoso', 'Toyota', 'Innova', 2018],
            ['Rizky Fadillah', 'Honda', 'Beat', 2021],
            ['Ahmad Fauzi', 'Daihatsu', 'Xenia', 2020],
            ['Putri Aulia', 'Honda', 'Brio', 2022],
            ['Fikri Hidayat', 'Yamaha', 'Aerox', 2023],
            ['Indah Permata', 'Suzuki', 'Ertiga', 2021],
            ['Yoga Saputra', 'Honda', 'PCX', 2024],
        ];

        foreach ($daftarKendaraan as $i => [$pemilik, $merek, $model, $tahun]) {
            User::where('name', $pemilik)->firstOrFail()->kendaraan()->create([
                'merek' => $merek,
                'model' => $model,
                'tahun' => $tahun,
                'plat_nomor' => 'BM '.(1000 + $i * 517).' '.chr(65 + $i).'X',
            ]);
        }
    }
}
