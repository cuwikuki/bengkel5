<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class DetailPenerimaanBarang extends Model
{

    protected $table = 'detail_penerimaan_barang';

    protected $guarded = ['id'];

    public function produk()
    {
        return $this->belongsTo(Produk::class)->withTrashed();
    }
}
