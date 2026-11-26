<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Montir extends Model
{
    use SoftDeletes;

    protected $table = 'montir';

    protected $guarded = ['id'];

    protected $casts = ["aktif" => "boolean"];

    public function booking()
    {
        return $this->hasMany(Booking::class);
    }
}
