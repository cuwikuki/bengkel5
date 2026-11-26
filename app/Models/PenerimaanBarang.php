<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class PenerimaanBarang extends Model
{

    protected $table = 'penerimaan_barang';

    protected $guarded = ['id'];

    protected $casts = ["tanggal_terima" => "date"];

    public function pemasok()
    {
        return $this->belongsTo(Pemasok::class)->withTrashed();
    }

    public function detail()
    {
        return $this->hasMany(DetailPenerimaanBarang::class);
    }

    public function pembuat()
    {
        return $this->belongsTo(User::class, "dibuat_oleh");
    }
}
