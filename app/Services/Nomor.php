<?php

namespace App\Services;

use Illuminate\Support\Facades\DB;

class Nomor
{
    /** Contoh: RV-2611-0007 (prefix-tahunbulan-urut) */
    public static function buat(string $prefix, string $tabel, string $kolom): string
    {
        $awal = $prefix.'-'.now()->format('ym').'-';
        $terakhir = DB::table($tabel)->where($kolom, 'like', $awal.'%')->orderByDesc($kolom)->value($kolom);
        $urut = $terakhir ? ((int) substr($terakhir, -4)) + 1 : 1;

        return $awal.str_pad((string) $urut, 4, '0', STR_PAD_LEFT);
    }
}
