<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Kendaraan extends Model
{
    use SoftDeletes;

    protected $table = 'kendaraan';

    protected $guarded = ['id'];

    public function pengguna()
    {
        return $this->belongsTo(User::class, "pengguna_id");
    }

    public function getLabelAttribute(): string
    {
        return trim($this->merek." ".$this->model.($this->tahun ? " (".$this->tahun.")" : "").($this->plat_nomor ? " · ".$this->plat_nomor : ""));
    }
}
