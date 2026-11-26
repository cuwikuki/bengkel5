<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Produk extends Model
{
    use SoftDeletes;

    protected $table = 'produk';

    protected $guarded = ['id'];

    protected $casts = [
        'aktif' => 'boolean',
        'bisa_preorder' => 'boolean',
        'stok_diperbarui_pada' => 'datetime',
        'harga' => 'decimal:2',
        'harga_modal' => 'decimal:2',
    ];

    public function kategori()
    {
        return $this->belongsTo(Kategori::class)->withTrashed();
    }

    public function gambar()
    {
        return $this->hasMany(GambarProduk::class)->orderByDesc('utama')->orderBy('id');
    }

    public function gambarUtama()
    {
        return $this->hasOne(GambarProduk::class)->orderByDesc('utama')->orderBy('id');
    }

    public function mutasi()
    {
        return $this->hasMany(MutasiStok::class)->latest();
    }

    public function itemPesanan()
    {
        return $this->hasMany(ItemPesanan::class);
    }

    public function scopeAktif(Builder $q): Builder
    {
        return $q->where('aktif', true);
    }

    /** Status ketersediaan untuk konsumen: ready | menipis | preorder | habis */
    public function getStatusStokAttribute(): string
    {
        if ($this->stok <= 0) {
            return $this->bisa_preorder ? 'preorder' : 'habis';
        }

        return $this->stok <= $this->stok_minimum ? 'menipis' : 'ready';
    }

    public function getLabelStokAttribute(): string
    {
        return match ($this->status_stok) {
            'ready' => 'Ready Stock',
            'menipis' => 'Stok Terbatas',
            'preorder' => 'Pre-Order',
            default => 'Stok Habis',
        };
    }

    public function getDaftarKompatibilitasAttribute(): array
    {
        return collect(explode(',', (string) $this->kompatibilitas))
            ->map(fn ($v) => trim($v))->filter()->values()->all();
    }

    public function getDaftarKeunggulanAttribute(): array
    {
        return collect(preg_split('/\r\n|\n|\r/', (string) $this->keunggulan))
            ->map(fn ($v) => trim($v, " -•\t"))->filter()->values()->all();
    }

    public function getDaftarSpesifikasiAttribute(): array
    {
        // format per baris: "Label: Nilai"
        return collect(preg_split('/\r\n|\n|\r/', (string) $this->spesifikasi))
            ->map(fn ($v) => trim($v))->filter()
            ->map(function ($baris) {
                $bagian = explode(':', $baris, 2);

                return count($bagian) === 2
                    ? ['label' => trim($bagian[0]), 'nilai' => trim($bagian[1])]
                    : ['label' => '', 'nilai' => $baris];
            })->values()->all();
    }

    public function getUrlGambarAttribute(): ?string
    {
        return $this->gambarUtama?->url;
    }

    public function getLabelJenisAttribute(): string
    {
        return ['motor' => 'Motor', 'mobil' => 'Mobil'][$this->jenis_kendaraan] ?? 'Universal';
    }

    public function cocokDengan(?Kendaraan $kendaraan): bool
    {
        if (! $kendaraan) {
            return false;
        }
        $teks = strtolower((string) $this->kompatibilitas);
        if (str_contains($teks, 'universal')) {
            return true;
        }

        return str_contains($teks, strtolower($kendaraan->merek.' '.$kendaraan->model))
            || str_contains($teks, strtolower($kendaraan->model));
    }
}
