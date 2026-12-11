<?php

namespace Database\Seeders;

use App\Models\Jasa;
use App\Models\KategoriJasa;
use Illuminate\Database\Seeder;

class JasaSeeder extends Seeder
{
    public function run(): void
    {
        $kategori = KategoriJasa::pluck('id', 'nama');

        // [kategori, nama, harga, durasi (menit), perlu konfirmasi harga, deskripsi]
        $daftarJasa = [
            ['Pemasangan Kelistrikan & Lampu', 'Pasang Lampu LED Utama', 75000, 45, false, 'Penggantian bohlam halogen ke LED termasuk pengecekan arah sorot.'],
            ['Pemasangan Kelistrikan & Lampu', 'Retrofit Projector Biled', 350000, 180, false, 'Bongkar reflektor, pasang projector, seal ulang lampu agar tidak berembun.'],
            ['Pemasangan Kelistrikan & Lampu', 'Pasang Fog Lamp + Saklar', 120000, 60, false, 'Pemasangan lampu kabut lengkap dengan relay dan saklar dashboard.'],
            ['Pemasangan Audio & Multimedia', 'Instalasi Head Unit Android', 150000, 90, false, 'Pasang head unit + frame, setting kontrol setir & kamera.'],
            ['Pemasangan Audio & Multimedia', 'Pasang Speaker / Subwoofer', 100000, 60, false, 'Pemasangan speaker pintu atau subwoofer kolong beserta kabel.'],
            ['Pemasangan Audio & Multimedia', 'Pasang Kamera Mundur + Sensor', 125000, 75, false, 'Bor bumper untuk sensor, rapikan kabel kamera ke head unit.'],
            ['Body, Interior & Kaca Film', 'Pasang Cover Jok Full Set', 100000, 120, false, 'Pemasangan sarung jok 3 baris agar rapi dan kencang.'],
            ['Body, Interior & Kaca Film', 'Pasang Spoiler / Body Kit', null, 180, true, 'Harga menyesuaikan jenis body kit dan perlu/tidaknya pengecatan.'],
            ['Body, Interior & Kaca Film', 'Pasang Kaca Film', null, 240, true, 'Harga tergantung tipe mobil & jenis kaca film.'],
            ['Body, Interior & Kaca Film', 'Pasang Alarm & Central Lock', 175000, 120, false, 'Instalasi modul alarm, sirene, dan aktuator di setiap pintu.'],
            ['Variasi Motor & Velg', 'Ganti Velg + Balancing', 80000, 60, false, 'Bongkar pasang velg dan balancing roda.'],
            ['Variasi Motor & Velg', 'Pasang Aksesoris Motor', 40000, 30, false, 'Spion, footstep, handgrip, visor, box, dan sejenisnya.'],
            ['Variasi Motor & Velg', 'Pasang Alarm Motor Keyless', 85000, 60, false, 'Instalasi modul alarm keyless pada kelistrikan motor.'],
        ];

        foreach ($daftarJasa as [$namaKategori, $nama, $harga, $durasi, $perluKonfirmasi, $deskripsi]) {
            Jasa::create([
                'kategori_jasa_id' => $kategori[$namaKategori],
                'nama' => $nama,
                'harga' => $harga,
                'durasi_menit' => $durasi,
                'perlu_konfirmasi_harga' => $perluKonfirmasi,
                'deskripsi' => $deskripsi,
            ]);
        }
    }
}
