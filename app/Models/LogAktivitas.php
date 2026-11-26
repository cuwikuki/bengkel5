<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class LogAktivitas extends Model
{

    protected $table = 'log_aktivitas';

    protected $guarded = ['id'];

    public function pengguna()
    {
        return $this->belongsTo(User::class, "pengguna_id");
    }
}
