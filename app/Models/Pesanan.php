<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Pesanan extends Model
{
    use SoftDeletes;

    protected $table = 'pesanan';

    protected $guarded = ['id'];

    protected $casts = ['stok_sudah_dikurangi' => 'boolean'];

    public const STATUS = [
        'menunggu_pembayaran' => 'Menunggu Pembayaran',
        'pembayaran_dikonfirmasi' => 'Pembayaran Dikonfirmasi',
        'diproses' => 'Sedang Dikemas',
        'dikirim' => 'Dalam Pengiriman',
        'siap' => 'Siap Diambil / Dipasang',
        'selesai' => 'Selesai',
        'dibatalkan' => 'Dibatalkan',
    ];

    public const PENGIRIMAN = [
        'ambil_di_toko' => 'Ambil di Bengkel',
        'antar_toko' => 'Diantar Karyawan',
        'ekspedisi' => 'Jasa Ekspedisi',
    ];

    public function pengguna()
    {
        return $this->belongsTo(User::class, 'pengguna_id')->withTrashed();
    }

    public function item()
    {
        return $this->hasMany(ItemPesanan::class);
    }

    public function booking()
    {
        return $this->hasOne(Booking::class);
    }

    public function pembayaran()
    {
        return $this->hasOne(Pembayaran::class)->latestOfMany();
    }

    public function riwayat()
    {
        return $this->hasMany(RiwayatStatusPesanan::class)->orderBy('created_at')->orderBy('id');
    }

    public function getLabelStatusAttribute(): string
    {
        return self::STATUS[$this->status] ?? ucfirst(str_replace('_', ' ', $this->status));
    }

    public function getLabelPengirimanAttribute(): string
    {
        return self::PENGIRIMAN[$this->metode_pengiriman] ?? '-';
    }

    public function bisaDibatalkanPelanggan(): bool
    {
        return in_array($this->status, ['menunggu_pembayaran', 'pembayaran_dikonfirmasi']);
    }

    /** Tahapan pelacakan yang ditampilkan ke konsumen */
    public function tahapanPelacakan(): array
    {
        $tahap = ['menunggu_pembayaran', 'pembayaran_dikonfirmasi', 'diproses'];
        $tahap[] = $this->metode_pengiriman === 'ambil_di_toko' ? 'siap' : 'dikirim';
        $tahap[] = 'selesai';

        return $tahap;
    }
}
