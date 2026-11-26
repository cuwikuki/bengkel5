<?php

namespace App\Services;

use App\Models\Booking;
use App\Models\RiwayatStatusBooking;

class BookingService
{
    public static function ubahStatus(Booking $booking, string $statusBaru, ?string $catatan = null): void
    {
        $lama = $booking->status;
        $data = ['status' => $statusBaru];

        if ($statusBaru === 'sedang_dikerjakan' && ! $booking->waktu_mulai) {
            $data['waktu_mulai'] = now();
            if (! $booking->estimasi_selesai) {
                $durasi = max(30, (int) $booking->jasa()->sum('durasi_menit'));
                $data['estimasi_selesai'] = now()->addMinutes($durasi);
            }
        }
        if ($statusBaru === 'selesai') {
            $data['waktu_selesai'] = now();
        }

        $booking->update($data);
        RiwayatStatusBooking::create([
            'booking_id' => $booking->id,
            'status_awal' => $lama,
            'status_akhir' => $statusBaru,
            'catatan' => $catatan,
            'diubah_oleh' => auth()->id(),
        ]);
    }
}
