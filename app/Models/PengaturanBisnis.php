<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;

class PengaturanBisnis extends Model
{
    protected $table = 'pengaturan_bisnis';

    protected $guarded = ['id'];

    public const BAWAAN = [
        'nama_bengkel' => 'Rifki Variasi',
        'tagline' => 'Bengkel Variasi & Aksesoris Otomotif',
        'alamat' => 'Jl. Paus, Pekanbaru, Riau',
        'telepon' => '0812-7600-1234',
        'whatsapp' => '6281276001234',
        'email' => 'halo@rifkivariasi.id',
        'jam_buka' => '08:00',
        'jam_tutup' => '17:00',
        'jam_buka_minggu' => '09:30',
        'durasi_slot_menit' => '60',
        'hari_libur' => '',
        'ongkir_antar_toko' => '15000',
        'ongkir_ekspedisi' => '25000',
        'rekening_transfer' => 'BCA 1234567890 a.n. Rifki Variasi',
        'batas_pembatalan_jam' => '2',
    ];

    public static function semua(): array
    {
        return Cache::remember('pengaturan_bisnis', 600, function () {
            try {
                $db = static::query()->pluck('nilai', 'kunci')->all();
            } catch (\Throwable $e) {
                $db = [];
            }

            return array_merge(self::BAWAAN, $db);
        });
    }

    public static function nilai(string $kunci, $bawaan = null)
    {
        return static::semua()[$kunci] ?? $bawaan;
    }

    public static function simpan(array $data): void
    {
        foreach ($data as $kunci => $nilai) {
            static::updateOrCreate(['kunci' => $kunci], ['nilai' => $nilai]);
        }
        Cache::forget('pengaturan_bisnis');
    }
}
