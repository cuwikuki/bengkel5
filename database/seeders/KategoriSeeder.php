<?php

namespace Database\Seeders;

use App\Models\Kategori;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class KategoriSeeder extends Seeder
{
    public function run(): void
    {
        $daftarKategori = [
            ['Lampu & Kelistrikan', 'fa-solid fa-lightbulb', 'Lampu LED, projector, fog lamp, relay & kelistrikan.'],
            ['Audio & Multimedia', 'fa-solid fa-volume-high', 'Head unit, speaker, subwoofer, kamera mundur.'],
            ['Interior & Jok', 'fa-solid fa-couch', 'Cover jok, karpet, setir, aksesoris kabin.'],
            ['Eksterior & Body Kit', 'fa-solid fa-car-side', 'Spoiler, body kit, talang air, garnish.'],
            ['Velg & Ban', 'fa-solid fa-dharmachakra', 'Velg racing mobil & motor, ban, dop roda.'],
            ['Aksesoris Motor', 'fa-solid fa-motorcycle', 'Spion, handgrip, footstep, windshield motor.'],
            ['Keamanan & Alarm', 'fa-solid fa-shield-halved', 'Alarm, immobilizer, kunci tambahan, GPS tracker.'],
            ['Perawatan & Detailing', 'fa-solid fa-spray-can-sparkles', 'Wax, coating, pembersih, pengharum.'],
        ];

        foreach ($daftarKategori as [$nama, $ikon, $deskripsi]) {
            Kategori::create([
                'nama' => $nama,
                'slug' => Str::slug($nama),
                'deskripsi' => $deskripsi,
                'ikon' => $ikon,
                'created_at' => now()->subDays(60),
            ]);
        }
    }
}
