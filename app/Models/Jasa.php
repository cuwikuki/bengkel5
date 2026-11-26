<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Jasa extends Model
{
    use SoftDeletes;

    protected $table = 'jasa';

    protected $guarded = ['id'];

    protected $casts = ["perlu_konfirmasi_harga" => "boolean", "tersedia" => "boolean"];

    public function kategori()
    {
        return $this->belongsTo(KategoriJasa::class, "kategori_jasa_id");
    }
}
