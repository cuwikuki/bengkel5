<?php

namespace Database\Seeders;

use App\Models\Booking;
use App\Models\Jasa;
use App\Models\JasaBooking;
use App\Models\Montir;
use App\Models\RiwayatStatusBooking;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Database\Seeder;

class BookingSeeder extends Seeder
{
    private User $admin;

    private int $urutBooking = 0;

    public function run(): void
    {
        $this->admin = User::where('email', 'admin@rifki.test')->firstOrFail();

        $this->buatRiwayatBooking();
        $this->buatAntrean();
    }

    /** Booking yang sudah selesai beberapa hari lalu. */
    private function buatRiwayatBooking(): void
    {
        $pelanggan = $this->daftarPelanggan();
        $montir = Montir::orderBy('id')->get();
        $jasa = Jasa::orderBy('id')->get();

        for ($hari = 20; $hari >= 2; $hari -= 2) {
            $u = $pelanggan->random();
            $jasaDipilih = $jasa->whereNotNull('harga')->random(mt_rand(1, 2))->all();
            $jadwal = now()->subDays($hari)->setTime(mt_rand(8, 14), 0);

            $this->buatBooking($u, $u->kendaraan()->first(), $montir->random(), $jasaDipilih, $jadwal, 'selesai');
        }
    }

    /** Booking hari ini dan mendatang, untuk demo antrean montir. */
    private function buatAntrean(): void
    {
        $pelanggan = $this->daftarPelanggan();
        $montir = Montir::orderBy('id')->get();
        $jasa = Jasa::orderBy('id')->get();

        $dimas = User::where('email', 'pelanggan@rifki.test')->firstOrFail();
        $vario = $dimas->kendaraan()->where('model', 'Vario 160')->firstOrFail();
        $avanza = $dimas->kendaraan()->where('model', 'Avanza')->firstOrFail();

        $hariIni = now()->isSunday() ? now()->addDay() : now();
        $besok = $hariIni->copy()->addDay();
        $lusa = $hariIni->copy()->addDays(2);
        $kendaraan = fn (int $i) => $pelanggan[$i]->kendaraan()->first();

        $this->buatBooking($pelanggan[1], $kendaraan(1), $montir[3], [$jasa[11]], $hariIni->copy()->setTime(8, 0), 'selesai', 'Windshield visor NMAX');
        $this->buatBooking($pelanggan[2], $kendaraan(2), $montir[1], [$jasa[3], $jasa[5]], $hariIni->copy()->setTime(9, 0), 'sedang_dikerjakan', 'Head unit Android + kamera (beli di toko)');
        $this->buatBooking($dimas, $vario, $montir[0], [$jasa[0]], $hariIni->copy()->setTime(10, 0), 'menunggu_pengerjaan', 'Lampu LED H6 (sudah beli)');
        $this->buatBooking($pelanggan[4], $kendaraan(4), $montir[2], [$jasa[6]], $hariIni->copy()->setTime(13, 0), 'dikonfirmasi', 'Cover jok MBtech');
        $this->buatBooking($pelanggan[6], $kendaraan(6), $montir[0], [$jasa[1]], $hariIni->copy()->setTime(13, 0), 'dikonfirmasi');
        $this->buatBooking($pelanggan[5], $kendaraan(5), null, [$jasa[7]], $besok->copy()->setTime(10, 0), 'menunggu_konfirmasi', 'Spoiler belakang belum cat');
        $this->buatBooking($dimas, $avanza, $montir[1], [$jasa[3]], $lusa->copy()->setTime(14, 0), 'diajukan', 'Head unit Android 9 inch');
        $this->buatBooking($pelanggan[7], $kendaraan(7), $montir[3], [$jasa[10]], $besok->copy()->setTime(9, 0), 'diajukan');
    }

    private function daftarPelanggan()
    {
        return User::where('peran', 'pelanggan')
            ->where('email', '!=', 'umum@rifki.test')
            ->orderBy('id')
            ->get();
    }

    private function buatBooking(User $pelanggan, $kendaraan, ?Montir $montir, array $daftarJasa, Carbon $mulai, string $status, ?string $infoBarang = null): void
    {
        $this->urutBooking++;

        $durasi = collect($daftarJasa)->sum('durasi_menit');
        $adaHargaKosong = collect($daftarJasa)->contains(fn ($j) => $j->harga === null);
        $sudahDikerjakan = in_array($status, ['sedang_dikerjakan', 'pengecekan', 'selesai']);

        $booking = Booking::create([
            'nomor_booking' => 'BK-'.$mulai->format('ym').'-'.str_pad((string) $this->urutBooking, 4, '0', STR_PAD_LEFT),
            'pengguna_id' => $pelanggan->id,
            'pesanan_id' => null,
            'jenis' => 'mandiri',
            'kendaraan_id' => $kendaraan?->id,
            'info_barang_pelanggan' => $infoBarang,
            'jadwal_mulai' => $mulai,
            'jadwal_selesai' => $mulai->copy()->addMinutes($durasi),
            'montir_id' => $montir?->id,
            'status' => $status,
            'total_harga_jasa' => collect($daftarJasa)->sum('harga'),
            'perlu_konfirmasi_harga' => $adaHargaKosong && $status === 'menunggu_konfirmasi',
            'waktu_mulai' => $sudahDikerjakan ? $mulai->copy()->addMinutes(5) : null,
            'estimasi_selesai' => $sudahDikerjakan ? $mulai->copy()->addMinutes($durasi + 5) : null,
            'waktu_selesai' => $status === 'selesai' ? $mulai->copy()->addMinutes($durasi) : null,
            'created_at' => $mulai->copy()->subDay(),
        ]);

        foreach ($daftarJasa as $jasa) {
            JasaBooking::create([
                'booking_id' => $booking->id,
                'jasa_id' => $jasa->id,
                'nama_jasa' => $jasa->nama,
                'harga' => $jasa->harga ?? 0,
                'durasi_menit' => $jasa->durasi_menit,
            ]);
        }

        $this->buatRiwayatStatus($booking, $pelanggan, $mulai);
    }

    private function buatRiwayatStatus(Booking $booking, User $pelanggan, Carbon $mulai): void
    {
        $alur = match ($booking->status) {
            'selesai' => ['diajukan', 'dikonfirmasi', 'menunggu_pengerjaan', 'sedang_dikerjakan', 'pengecekan', 'selesai'],
            'sedang_dikerjakan' => ['diajukan', 'dikonfirmasi', 'menunggu_pengerjaan', 'sedang_dikerjakan'],
            'menunggu_pengerjaan' => ['diajukan', 'dikonfirmasi', 'menunggu_pengerjaan'],
            'dikonfirmasi' => ['diajukan', 'dikonfirmasi'],
            default => [$booking->status],
        };

        $sebelum = null;
        foreach ($alur as $i => $status) {
            $waktu = $i === 0 ? $mulai->copy()->subDay() : $mulai->copy()->addMinutes(($i - 2) * 30);

            RiwayatStatusBooking::create([
                'booking_id' => $booking->id,
                'status_awal' => $sebelum,
                'status_akhir' => $status,
                'catatan' => $i === 0 ? 'Booking diajukan oleh pelanggan' : null,
                'diubah_oleh' => $i === 0 ? $pelanggan->id : $this->admin->id,
                'created_at' => $waktu,
                'updated_at' => $waktu,
            ]);
            $sebelum = $status;
        }
    }
}
