<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Pembayaran extends Model
{

    protected $table = 'pembayaran';

    protected $guarded = ['id'];

    protected $casts = ["dibayar_pada" => "datetime", "diverifikasi_pada" => "datetime"];

    public function pesanan()
    {
        return $this->belongsTo(Pesanan::class);
    }

    public function booking()
    {
        return $this->belongsTo(Booking::class);
    }

    public function verifikator()
    {
        return $this->belongsTo(User::class, "diverifikasi_oleh");
    }
}
