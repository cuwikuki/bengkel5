<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class KategoriJasa extends Model
{

    protected $table = 'kategori_jasa';

    protected $guarded = ['id'];

    public function jasa()
    {
        return $this->hasMany(Jasa::class);
    }
}
