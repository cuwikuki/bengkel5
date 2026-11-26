<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class JasaBooking extends Model
{

    protected $table = 'jasa_booking';

    protected $guarded = ['id'];

    public function jasa()
    {
        return $this->belongsTo(Jasa::class)->withTrashed();
    }
}
