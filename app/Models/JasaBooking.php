<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class JasaBooking extends Model
{

    protected $table = 'jasa_booking';

    protected $guarded = ['id'];

    /** Baris pemasangan gratis untuk produk yang dibeli lewat checkout */
    public const PEMASANGAN_PRODUK = 'Pemasangan produk';

    public const DURASI_PEMASANGAN_PRODUK = 60;

    public function getGratisAttribute(): bool
    {
        return $this->jasa_id === null && $this->nama_jasa === self::PEMASANGAN_PRODUK;
    }

    public function jasa()
    {
        return $this->belongsTo(Jasa::class)->withTrashed();
    }
}
