<?php

namespace Database\Seeders;

use App\Models\Montir;
use Illuminate\Database\Seeder;

class MontirSeeder extends Seeder
{
    public function run(): void
    {
        Montir::create(['nama' => 'Udin Saputra', 'telepon' => '081371110001', 'spesialisasi' => 'Kelistrikan & Lampu']);
        Montir::create(['nama' => 'Rahmat Hidayat', 'telepon' => '081371110002', 'spesialisasi' => 'Audio & Multimedia']);
        Montir::create(['nama' => 'Andi Pratama', 'telepon' => '081371110003', 'spesialisasi' => 'Body, Interior & Kaca Film']);
        Montir::create(['nama' => 'Fajar Ramadhan', 'telepon' => '081371110004', 'spesialisasi' => 'Motor & Velg']);
    }
}
