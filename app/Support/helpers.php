<?php

use App\Models\PengaturanBisnis;
use Carbon\Carbon;

if (! function_exists('rupiah')) {
    function rupiah($angka): string
    {
        return 'Rp'.number_format((float) $angka, 0, ',', '.');
    }
}

if (! function_exists('tgl')) {
    function tgl($tanggal, string $format = 'd M Y'): string
    {
        if (! $tanggal) {
            return '-';
        }

        return Carbon::parse($tanggal)->locale('id')->translatedFormat($format);
    }
}

if (! function_exists('pengaturan')) {
    function pengaturan(string $kunci, $bawaan = null)
    {
        return PengaturanBisnis::nilai($kunci, $bawaan);
    }
}

if (! function_exists('warna_status')) {
    /** Kelas warna badge untuk semua jenis status di sistem */
    function warna_status(?string $status): string
    {
        return match ($status) {
            'selesai', 'lunas', 'ready', 'dikonfirmasi', 'aktif' => 'success',
            'menunggu_pembayaran', 'menunggu', 'diajukan', 'menunggu_konfirmasi', 'menipis', 'preorder' => 'warning',
            'pembayaran_dikonfirmasi', 'diproses', 'menunggu_pengerjaan' => 'info',
            'dikirim', 'sedang_dikerjakan', 'pengecekan', 'siap' => 'primary',
            'dibatalkan', 'ditolak', 'gagal', 'habis', 'nonaktif' => 'danger',
            default => 'secondary',
        };
    }
}

if (! function_exists('label_status_bayar')) {
    function label_status_bayar(?string $status): string
    {
        return ['menunggu' => 'Menunggu', 'lunas' => 'Lunas', 'gagal' => 'Gagal'][$status] ?? '-';
    }
}
