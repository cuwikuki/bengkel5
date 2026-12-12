<?php

namespace App\Services;

use App\Models\Booking;
use App\Models\Montir;
use Carbon\Carbon;
use Illuminate\Support\Collection;

/**
 * F-05: ketersediaan slot & beban antrean montir.
 */
class JadwalService
{
    public static function hariLibur(Carbon $tanggal): bool
    {
        $libur = array_map('trim', explode(',', strtolower((string) pengaturan('hari_libur', ''))));
        $namaHari = strtolower($tanggal->locale('id')->dayName);

        return in_array($namaHari, $libur);
    }

    /** Jam buka pada tanggal tertentu; hari Minggu bisa mulai lebih siang. */
    public static function jamBuka(Carbon $tanggal): string
    {
        $jamMinggu = $tanggal->isSunday() ? pengaturan('jam_buka_minggu') : null;

        return $jamMinggu ?: pengaturan('jam_buka', '08:00');
    }

    /** Teks jam operasional untuk ditampilkan di website. */
    public static function keteranganJam(): string
    {
        $tutup = pengaturan('jam_tutup', '17:00');
        $teks = pengaturan('jam_buka', '08:00').'–'.$tutup;

        $minggu = Carbon::now()->next(Carbon::SUNDAY);
        if (! self::hariLibur($minggu) && self::jamBuka($minggu) !== pengaturan('jam_buka', '08:00')) {
            $teks .= ' (Minggu '.self::jamBuka($minggu).'–'.$tutup.')';
        }

        return $teks;
    }

    /**
     * Daftar slot untuk satu tanggal.
     * Jika $montirId null → slot tersedia bila minimal satu montir bebas.
     *
     * @return array<int, array{jam:string, mulai:Carbon, selesai:Carbon, tersedia:bool, montir_bebas:int}>
     */
    public static function slot(Carbon $tanggal, int $durasiMenit, ?int $montirId = null, ?int $abaikanBookingId = null): array
    {
        $tanggal = $tanggal->copy()->startOfDay();
        if (self::hariLibur($tanggal)) {
            return [];
        }

        [$jb, $mb] = array_map('intval', explode(':', self::jamBuka($tanggal)));
        [$jt, $mt] = array_map('intval', explode(':', pengaturan('jam_tutup', '17:00')));
        $langkah = max(30, (int) pengaturan('durasi_slot_menit', 60));
        $durasiMenit = max(30, $durasiMenit);

        $buka = $tanggal->copy()->setTime($jb, $mb);
        $tutup = $tanggal->copy()->setTime($jt, $mt);

        $montirIds = $montirId ? collect([$montirId]) : Montir::where('aktif', true)->pluck('id');
        $booking = Booking::aktif()
            ->when($abaikanBookingId, fn ($q) => $q->where('id', '!=', $abaikanBookingId))
            ->whereDate('jadwal_mulai', $tanggal->toDateString())
            ->get(['id', 'montir_id', 'jadwal_mulai', 'jadwal_selesai']);

        // Booking tanpa montir tetap "memakan" satu kapasitas montir
        $tanpaMontir = $booking->whereNull('montir_id');

        $hasil = [];
        for ($mulai = $buka->copy(); $mulai->copy()->addMinutes($durasiMenit)->lte($tutup); $mulai->addMinutes($langkah)) {
            $selesai = $mulai->copy()->addMinutes($durasiMenit);
            $bertabrakan = fn ($b) => $b->jadwal_mulai < $selesai && $b->jadwal_selesai > $mulai;

            $bebas = $montirIds->filter(fn ($id) => $booking->where('montir_id', $id)->filter($bertabrakan)->isEmpty())->count();
            if (! $montirId) {
                $bebas -= $tanpaMontir->filter($bertabrakan)->count();
            }

            $hasil[] = [
                'jam' => $mulai->format('H:i'),
                'mulai' => $mulai->copy(),
                'selesai' => $selesai,
                'tersedia' => $bebas > 0 && $mulai->isFuture(),
                'montir_bebas' => max(0, $bebas),
            ];
        }

        return $hasil;
    }

    public static function slotTersedia(Carbon $mulai, int $durasiMenit, ?int $montirId, ?int $abaikanBookingId = null): bool
    {
        foreach (self::slot($mulai, $durasiMenit, $montirId, $abaikanBookingId) as $s) {
            if ($s['jam'] === $mulai->format('H:i')) {
                return $s['tersedia'];
            }
        }

        return false;
    }

    /** Beban antrean per montir pada tanggal tertentu */
    public static function bebanMontir(Carbon $tanggal): Collection
    {
        return Montir::where('aktif', true)->orderBy('nama')->get()->map(function ($m) use ($tanggal) {
            $m->jumlah_antrean = Booking::aktif()->where('montir_id', $m->id)
                ->whereDate('jadwal_mulai', $tanggal->toDateString())->count();
            $m->sedang_bekerja = Booking::where('montir_id', $m->id)->where('status', 'sedang_dikerjakan')->exists();

            return $m;
        });
    }
}
