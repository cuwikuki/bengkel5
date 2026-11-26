<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Keranjang extends Model
{

    protected $table = 'keranjang';

    protected $guarded = ['id'];

    public function item()
    {
        return $this->hasMany(ItemKeranjang::class);
    }

    public function pengguna()
    {
        return $this->belongsTo(User::class, "pengguna_id");
    }
}
