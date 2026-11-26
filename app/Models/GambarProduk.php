<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class GambarProduk extends Model
{

    protected $table = 'gambar_produk';

    protected $guarded = ['id'];

    protected $casts = ["utama" => "boolean"];

    public function produk()
    {
        return $this->belongsTo(Produk::class);
    }

    public function getUrlAttribute(): string
    {
        return asset($this->lokasi_file);
    }
}
