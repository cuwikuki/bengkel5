<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class RiwayatStatusPesanan extends Model
{

    protected $table = 'riwayat_status_pesanan';

    protected $guarded = ['id'];

    public function pesanan()
    {
        return $this->belongsTo(Pesanan::class);
    }

    public function pengubah()
    {
        return $this->belongsTo(User::class, "diubah_oleh");
    }
}
