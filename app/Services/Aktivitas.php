<?php

namespace App\Services;

use App\Models\LogAktivitas;
use Illuminate\Database\Eloquent\Model;

class Aktivitas
{
    public static function catat(string $aksi, ?string $deskripsi = null, ?Model $subjek = null): void
    {
        LogAktivitas::create([
            'pengguna_id' => auth()->id(),
            'aksi' => $aksi,
            'subjek_type' => $subjek ? $subjek::class : null,
            'subjek_id' => $subjek?->getKey(),
            'deskripsi' => $deskripsi,
        ]);
    }
}
