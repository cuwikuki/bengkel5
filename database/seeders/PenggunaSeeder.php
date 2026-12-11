<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class PenggunaSeeder extends Seeder
{
    public function run(): void
    {
        $this->buatStaf();
        $this->buatPelanggan();
    }

    private function buatStaf(): void
    {
        User::create(['name' => 'Om Naf', 'email' => 'owner@rifki.test', 'password' => 'password', 'telepon' => '081276001234', 'peran' => 'owner']);
        User::create(['name' => 'Rafif Admin', 'email' => 'admin@rifki.test', 'password' => 'password', 'telepon' => '081276005678', 'peran' => 'admin']);
        User::create(['name' => 'Nayla Kasir', 'email' => 'kasir@rifki.test', 'password' => 'password', 'telepon' => '081276009999', 'peran' => 'admin']);
    }

    private function buatPelanggan(): void
    {
        // Akun penampung transaksi kasir tanpa login
        User::create(['name' => 'Pelanggan Umum (Kasir)', 'email' => 'umum@rifki.test', 'password' => Str::random(24), 'peran' => 'pelanggan', 'aktif' => false]);

        // Akun pelanggan untuk demo
        User::create(['name' => 'Dimas Pratama', 'email' => 'pelanggan@rifki.test', 'password' => 'password', 'telepon' => '081365551234', 'alamat' => 'Jl. Sudirman No. 45, Pekanbaru', 'peran' => 'pelanggan']);

        $daftarNama = [
            'Siti Rahmawati', 'Budi Santoso', 'Rizky Fadillah', 'Ahmad Fauzi',
            'Putri Aulia', 'Fikri Hidayat', 'Indah Permata', 'Yoga Saputra',
        ];

        foreach ($daftarNama as $i => $nama) {
            User::create([
                'name' => $nama,
                'email' => Str::slug($nama, '.').'@mail.test',
                'password' => 'password',
                'telepon' => '0812'.str_pad((string) (7000000 + $i * 3131), 8, '0', STR_PAD_LEFT),
                'alamat' => 'Pekanbaru, Riau',
                'peran' => 'pelanggan',
                'created_at' => now()->subDays(40 - $i * 3),
            ]);
        }
    }
}
