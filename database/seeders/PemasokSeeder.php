<?php

namespace Database\Seeders;

use App\Models\Pemasok;
use Illuminate\Database\Seeder;

class PemasokSeeder extends Seeder
{
    public function run(): void
    {
        Pemasok::create(['nama' => 'CV Sinar Variasi Jakarta', 'telepon' => '021-5553311', 'alamat' => 'Jl. Kenari, Jakarta Pusat']);
        Pemasok::create(['nama' => 'PT Audio Mandiri Sejahtera', 'telepon' => '061-7774412', 'alamat' => 'Jl. Gatot Subroto, Medan']);
        Pemasok::create(['nama' => 'Toko Lampu Terang Abadi', 'telepon' => '0761-889201', 'alamat' => 'Jl. Riau, Pekanbaru']);
    }
}
