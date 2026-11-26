<?php

namespace App\Services;

use App\Models\MutasiStok;
use App\Models\Produk;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Validation\ValidationException;

/**
 * Satu-satunya pintu perubahan stok, agar setiap perubahan tercatat di mutasi_stok
 * (F-01: transaksi terintegrasi stok, A5: riwayat mutasi).
 */
class StokService
{
    /**
     * @param  int  $jumlah  bertanda: + menambah stok, - mengurangi stok
     */
    public static function ubah(Produk $produk, int $jumlah, string $tipe, ?Model $referensi = null, ?string $catatan = null, bool $bolehMinus = false): MutasiStok
    {
        $produk = Produk::withTrashed()->lockForUpdate()->findOrFail($produk->id);
        $sebelum = (int) $produk->stok;
        $sesudah = $sebelum + $jumlah;

        if ($sesudah < 0 && ! $bolehMinus) {
            throw ValidationException::withMessages([
                'stok' => "Stok {$produk->nama} tidak mencukupi (tersisa {$sebelum}).",
            ]);
        }

        $produk->forceFill([
            'stok' => max(0, $sesudah),
            'stok_diperbarui_pada' => now(),
        ])->save();

        return MutasiStok::create([
            'produk_id' => $produk->id,
            'tipe' => $tipe,
            'jumlah' => $jumlah,
            'stok_sebelum' => $sebelum,
            'stok_sesudah' => max(0, $sesudah),
            'referensi_type' => $referensi ? $referensi::class : null,
            'referensi_id' => $referensi?->getKey(),
            'catatan' => $catatan,
            'dibuat_oleh' => auth()->id(),
        ]);
    }
}
