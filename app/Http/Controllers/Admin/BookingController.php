<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Montir;
use App\Models\Pembayaran;
use App\Services\Aktivitas;
use App\Services\BookingService;
use App\Services\JadwalService;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class BookingController extends Controller
{
    public function index(Request $request)
    {
        $booking = Booking::with(['pengguna', 'montir', 'jasa', 'kendaraan'])
            ->when($request->input('status') === 'baru', fn ($q) => $q->whereIn('status', ['diajukan', 'menunggu_konfirmasi']))
            ->when($request->filled('status') && $request->status !== 'baru', fn ($q) => $q->where('status', $request->status))
            ->when($request->filled('tanggal'), fn ($q) => $q->whereDate('jadwal_mulai', $request->tanggal))
            ->when($request->filled('montir'), fn ($q) => $q->where('montir_id', $request->montir))
            ->when($request->filled('q'), fn ($q) => $q->where(fn ($w) => $w->where('nomor_booking', 'like', '%'.$request->q.'%')->orWhereHas('pengguna', fn ($u) => $u->where('name', 'like', '%'.$request->q.'%'))))
            ->orderByRaw("CASE WHEN status IN ('diajukan','menunggu_konfirmasi') THEN 0 WHEN status IN ('dikonfirmasi','menunggu_pengerjaan','sedang_dikerjakan','pengecekan') THEN 1 ELSE 2 END")
            ->orderBy('jadwal_mulai', $request->input('status') === 'selesai' ? 'desc' : 'asc')
            ->paginate(15)->withQueryString();
        $montir = Montir::orderBy('nama')->get();
        $hitung = Booking::selectRaw('status, COUNT(*) as n')->groupBy('status')->pluck('n', 'status');

        return view('admin.booking.index', compact('booking', 'montir', 'hitung'));
    }

    public function show(Booking $booking)
    {
        $booking->load(['pengguna', 'montir', 'jasa', 'kendaraan', 'riwayat.pengubah', 'pesanan.item', 'pembayaran']);
        $montir = JadwalService::bebanMontir($booking->jadwal_mulai);

        return view('admin.booking.show', compact('booking', 'montir'));
    }

    /** F-06/F-07: antrean kerja montir per tanggal */
    public function antrean(Request $request)
    {
        $tanggal = $request->filled('tanggal') ? Carbon::parse($request->tanggal) : today();
        $booking = Booking::with(['pengguna', 'jasa', 'kendaraan', 'pesanan.item'])
            ->whereDate('jadwal_mulai', $tanggal)->whereNotIn('status', ['dibatalkan', 'ditolak'])
            ->orderBy('jadwal_mulai')->get();
        $montir = Montir::where('aktif', true)->orderBy('nama')->get();
        $kolom = $montir->map(fn ($m) => ['montir' => $m, 'tugas' => $booking->where('montir_id', $m->id)->values()]);
        $belumDitentukan = $booking->whereNull('montir_id')->values();

        return view('admin.antrean', compact('tanggal', 'kolom', 'belumDitentukan', 'booking'));
    }

    public function aksi(Request $request, Booking $booking)
    {
        $data = $request->validate([
            'aksi' => ['required', Rule::in(['konfirmasi', 'tolak', 'tiba', 'mulai', 'pengecekan', 'selesai', 'batal', 'ubah_jadwal', 'lunas'])],
            'montir_id' => ['nullable', 'exists:montir,id'],
            'tanggal' => ['nullable', 'date'],
            'jam' => ['nullable', 'date_format:H:i'],
            'harga' => ['nullable', 'array'],
            'harga.*' => ['nullable', 'numeric', 'min:0'],
            'estimasi_menit' => ['nullable', 'integer', 'min:5', 'max:1440'],
            'catatan_admin' => ['nullable', 'string', 'max:500'],
        ]);
        $aksi = $data['aksi'];
        $catatan = $data['catatan_admin'] ?? null;

        $hasil = DB::transaction(function () use ($booking, $data, $aksi, $catatan) {
            if (in_array($aksi, ['konfirmasi', 'ubah_jadwal'])) {
                $montirId = $data['montir_id'] ?? $booking->montir_id;
                if (! $montirId) {
                    return 'Pilih montir terlebih dahulu.';
                }
                $mulai = ! empty($data['tanggal']) && ! empty($data['jam']) ? Carbon::parse($data['tanggal'].' '.$data['jam']) : $booking->jadwal_mulai;
                $durasi = max(30, (int) $booking->jasa()->sum('durasi_menit'));
                $selesai = $mulai->copy()->addMinutes($durasi);
                $bentrok = Booking::aktif()->where('id', '!=', $booking->id)->where('montir_id', $montirId)
                    ->where('jadwal_mulai', '<', $selesai)->where('jadwal_selesai', '>', $mulai)->exists();
                if ($bentrok) {
                    return 'Jadwal montir tersebut bentrok dengan booking lain. Pilih montir/jam lain.';
                }

                // Tetapkan harga jasa yang perlu dikonfirmasi
                if (! empty($data['harga'])) {
                    foreach ($booking->jasa as $j) {
                        if (isset($data['harga'][$j->id]) && $data['harga'][$j->id] !== null) {
                            $j->update(['harga' => $data['harga'][$j->id]]);
                        }
                    }
                }
                $total = (float) $booking->jasa()->sum('harga');
                if ($booking->perlu_konfirmasi_harga && $aksi === 'konfirmasi' && $booking->jasa()->whereNotNull('jasa_id')->where('harga', '<=', 0)->exists()) {
                    return 'Tetapkan harga untuk semua jasa yang perlu konfirmasi.';
                }
                $booking->update([
                    'montir_id' => $montirId, 'jadwal_mulai' => $mulai, 'jadwal_selesai' => $selesai,
                    'total_harga_jasa' => $total, 'perlu_konfirmasi_harga' => false,
                    'catatan_admin' => $catatan ?? $booking->catatan_admin,
                ]);
                // sinkronkan total pesanan bila booking bersama pesanan dan belum dibayar
                if ($booking->pesanan && $booking->pesanan->status_pembayaran !== 'lunas') {
                    $p = $booking->pesanan;
                    $p->update(['subtotal_jasa' => $total, 'total_bayar' => $p->subtotal_produk + $total + $p->ongkir]);
                    $p->pembayaran?->update(['jumlah' => $p->total_bayar]);
                }
                if ($aksi === 'konfirmasi') {
                    BookingService::ubahStatus($booking, 'dikonfirmasi', trim('Dikonfirmasi admin, montir: '.$booking->fresh()->montir->nama.'. '.$catatan));
                } else {
                    BookingService::ubahStatus($booking, $booking->status, 'Jadwal diubah ke '.tgl($mulai, 'd M Y H:i').'. '.$catatan);
                }

                return null;
            }

            $peta = ['tolak' => 'ditolak', 'tiba' => 'menunggu_pengerjaan', 'mulai' => 'sedang_dikerjakan', 'pengecekan' => 'pengecekan', 'selesai' => 'selesai', 'batal' => 'dibatalkan'];
            if (isset($peta[$aksi])) {
                if ($aksi === 'mulai' && ! empty($data['estimasi_menit'])) {
                    $booking->update(['estimasi_selesai' => now()->addMinutes((int) $data['estimasi_menit'])]);
                }
                if (in_array($aksi, ['tolak', 'batal']) && $catatan) {
                    $booking->update(['catatan_admin' => $catatan]);
                }
                $default = ['tiba' => 'Kendaraan tiba di bengkel, menunggu giliran', 'mulai' => 'Montir mulai mengerjakan', 'pengecekan' => 'Pengecekan akhir hasil pemasangan', 'selesai' => 'Pemasangan selesai, kendaraan siap diambil'];
                BookingService::ubahStatus($booking, $peta[$aksi], $catatan ?: ($default[$aksi] ?? null));
                if ($aksi === 'selesai' && $booking->pesanan && in_array($booking->pesanan->status, ['pembayaran_dikonfirmasi', 'diproses'])) {
                    \App\Services\PesananService::ubahStatus($booking->pesanan, 'siap', 'Barang sudah terpasang pada kendaraan');
                }

                return null;
            }

            if ($aksi === 'lunas') {
                $bayar = $booking->pembayaran ?: Pembayaran::create(['booking_id' => $booking->id, 'metode' => 'tunai', 'jumlah' => $booking->total_harga_jasa, 'status' => 'menunggu']);
                $bayar->update(['status' => 'lunas', 'dibayar_pada' => $bayar->dibayar_pada ?? now(), 'diverifikasi_oleh' => auth()->id(), 'diverifikasi_pada' => now()]);

                return null;
            }

            return 'Aksi tidak dikenal.';
        });

        if ($hasil) {
            return back()->with('error', $hasil)->withInput();
        }
        Aktivitas::catat('booking_'.$aksi, "Booking {$booking->nomor_booking}: {$aksi}", $booking);

        return back()->with('sukses', "Booking <b>{$booking->nomor_booking}</b> diperbarui: ".$booking->fresh()->label_status.'.');
    }
}
