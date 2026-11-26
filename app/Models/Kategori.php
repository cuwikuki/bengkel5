<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Kategori extends Model
{
    use SoftDeletes;

    protected $table = 'kategori';

    protected $guarded = ['id'];

    public function produk()
    {
        return $this->hasMany(Produk::class);
    }

    public function getIkonKelasAttribute(): string
    {
        return $this->ikon ?: "fa-solid fa-box";
    }
}
