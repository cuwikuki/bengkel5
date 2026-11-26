<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Booking extends Model
{
    use SoftDeletes;

    protected $table = 'booking';

    protected $guarded = ['id'];

    protected $casts = [
        'jadwal_mulai' => 'datetime',
        'jadwal_selesai' => 'datetime',
        'waktu_mulai' => 'datetime',
        'estimasi_selesai' => 'datetime',
        'waktu_selesai' => 'datetime',
        'perlu_konfirmasi_harga' => 'boolean',
    ];

    public const STATUS = [
        'diajukan' => 'Diajukan',
        'menunggu_konfirmasi' => 'Menunggu Konfirmasi Harga',
        'dikonfirmasi' => 'Dikonfirmasi',
        'menunggu_pengerjaan' => 'Menunggu Giliran',
        'sedang_dikerjakan' => 'Sedang Dikerjakan',
        'pengecekan' => 'Pengecekan Akhir',
        'selesai' => 'Selesai · Siap Diambil',
        'dibatalkan' => 'Dibatalkan',
        'ditolak' => 'Ditolak',
    ];

    /** Status yang masih menempati slot jadwal montir */
    public const STATUS_AKTIF = ['diajukan', 'menunggu_konfirmasi', 'dikonfirmasi', 'menunggu_pengerjaan', 'sedang_dikerjakan', 'pengecekan'];

    public const TAHAPAN = ['diajukan', 'dikonfirmasi', 'menunggu_pengerjaan', 'sedang_dikerjakan', 'pengecekan', 'selesai'];

    public function pengguna()
    {
        return $this->belongsTo(User::class, 'pengguna_id')->withTrashed();
    }

    public function pesanan()
    {
        return $this->belongsTo(Pesanan::class);
    }

    public function kendaraan()
    {
        return $this->belongsTo(Kendaraan::class)->withTrashed();
    }

    public function montir()
    {
        return $this->belongsTo(Montir::class)->withTrashed();
    }

    public function jasa()
    {
        return $this->hasMany(JasaBooking::class);
    }

    public function pembayaran()
    {
        return $this->hasOne(Pembayaran::class)->latestOfMany();
    }

    public function riwayat()
    {
        return $this->hasMany(RiwayatStatusBooking::class)->orderBy('created_at')->orderBy('id');
    }

    public function getLabelStatusAttribute(): string
    {
        return self::STATUS[$this->status] ?? ucfirst(str_replace('_', ' ', $this->status));
    }

    public function bisaDibatalkanPelanggan(): bool
    {
        return in_array($this->status, ['diajukan', 'menunggu_konfirmasi', 'dikonfirmasi']);
    }

    public function scopeAktif($q)
    {
        return $q->whereIn('status', self::STATUS_AKTIF);
    }
}
