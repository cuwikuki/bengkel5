<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Pemasok extends Model
{
    use SoftDeletes;

    protected $table = 'pemasok';

    protected $guarded = ['id'];

    public function penerimaan()
    {
        return $this->hasMany(PenerimaanBarang::class);
    }
}
