<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class MutasiStok extends Model
{

    protected $table = 'mutasi_stok';

    protected $guarded = ['id'];

    public function produk()
    {
        return $this->belongsTo(Produk::class)->withTrashed();
    }

    public function pembuat()
    {
        return $this->belongsTo(User::class, "dibuat_oleh");
    }

    public function referensi()
    {
        return $this->morphTo();
    }
}
