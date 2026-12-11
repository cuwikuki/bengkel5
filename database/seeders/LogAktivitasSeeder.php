<?php

namespace Database\Seeders;

use App\Models\LogAktivitas;
use App\Models\User;
use Illuminate\Database\Seeder;

class LogAktivitasSeeder extends Seeder
{
    public function run(): void
    {
        $owner = User::where('email', 'owner@rifki.test')->firstOrFail();
        $admin = User::where('email', 'admin@rifki.test')->firstOrFail();

        // [pengguna, aksi, deskripsi, berapa hari lalu]
        $daftarLog = [
            [$admin, 'tambah_produk', 'Menambahkan produk Pengharum Mobil Gel Premium', 10],
            [$admin, 'penerimaan_barang', 'Mencatat penerimaan barang dari Toko Lampu Terang Abadi', 5],
            [$owner, 'masuk', 'Om Naf masuk ke panel owner', 1],
            [$admin, 'konfirmasi_booking', 'Mengonfirmasi booking pemasangan cover jok', 0],
        ];

        foreach ($daftarLog as [$pengguna, $aksi, $deskripsi, $hari]) {
            LogAktivitas::create([
                'pengguna_id' => $pengguna->id,
                'aksi' => $aksi,
                'deskripsi' => $deskripsi,
                'created_at' => now()->subDays($hari)->subMinutes(30),
            ]);
        }
    }
}
