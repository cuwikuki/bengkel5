<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class RiwayatStatusBooking extends Model
{

    protected $table = 'riwayat_status_booking';

    protected $guarded = ['id'];

    public function booking()
    {
        return $this->belongsTo(Booking::class);
    }

    public function pengubah()
    {
        return $this->belongsTo(User::class, "diubah_oleh");
    }
}
