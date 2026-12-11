<?php

namespace Database\Seeders;

use App\Models\PengaturanBisnis;
use Illuminate\Database\Seeder;

class PengaturanBisnisSeeder extends Seeder
{
    public function run(): void
    {
        PengaturanBisnis::simpan(PengaturanBisnis::BAWAAN);
    }
}
