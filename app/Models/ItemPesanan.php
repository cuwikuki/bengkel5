<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class ItemPesanan extends Model
{

    protected $table = 'item_pesanan';

    protected $guarded = ['id'];

    public function produk()
    {
        return $this->belongsTo(Produk::class)->withTrashed();
    }

    public function pesanan()
    {
        return $this->belongsTo(Pesanan::class);
    }
}
