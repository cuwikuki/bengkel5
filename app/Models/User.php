<?php

namespace App\Models;

use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable, SoftDeletes;

    protected $fillable = ['name', 'email', 'password', 'telepon', 'alamat', 'peran', 'aktif'];

    protected $hidden = ['password', 'remember_token'];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'aktif' => 'boolean',
        ];
    }

    public const PERAN = ['owner' => 'Owner', 'admin' => 'Admin', 'pelanggan' => 'Pelanggan'];

    public function isOwner(): bool
    {
        return $this->peran === 'owner';
    }

    public function isAdmin(): bool
    {
        return $this->peran === 'admin';
    }

    public function isStaf(): bool
    {
        return in_array($this->peran, ['owner', 'admin']);
    }

    public function keranjang()
    {
        return $this->hasOne(Keranjang::class, 'pengguna_id');
    }

    public function kendaraan()
    {
        return $this->hasMany(Kendaraan::class, 'pengguna_id');
    }

    public function pesanan()
    {
        return $this->hasMany(Pesanan::class, 'pengguna_id');
    }

    public function booking()
    {
        return $this->hasMany(Booking::class, 'pengguna_id');
    }

    public function getInisialAttribute(): string
    {
        return collect(explode(' ', $this->name))->take(2)->map(fn ($k) => mb_strtoupper(mb_substr($k, 0, 1)))->implode('');
    }

    public function jumlahItemKeranjang(): int
    {
        return (int) ($this->keranjang?->item()->sum('jumlah') ?? 0);
    }
}
