<?php

namespace App\Http\Controllers\Toko;

use App\Http\Controllers\Controller;
use App\Models\RiwayatStatusBooking;
use App\Models\RiwayatStatusPesanan;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;

class AkunController extends Controller
{
    public function index()
    {
        $user = auth()->user();
        $ringkasan = [
            'pesanan_aktif' => $user->pesanan()->whereNotIn('status', ['selesai', 'dibatalkan'])->count(),
            'booking_aktif' => $user->booking()->aktif()->count(),
            'kendaraan' => $user->kendaraan()->count(),
            'total_belanja' => $user->pesanan()->where('status_pembayaran', 'lunas')->sum('total_bayar'),
        ];
        $pesananTerbaru = $user->pesanan()->latest()->take(3)->get();
        $bookingTerdekat = $user->booking()->aktif()->with(['montir', 'jasa'])->orderBy('jadwal_mulai')->take(3)->get();

        return view('toko.akun.index', compact('user', 'ringkasan', 'pesananTerbaru', 'bookingTerdekat'));
    }

    public function update(Request $request)
    {
        $user = auth()->user();
        $user->update($request->validate([
            'name' => ['required', 'string', 'max:100'],
            'email' => ['required', 'email', Rule::unique('users')->ignore($user->id)],
            'telepon' => ['nullable', 'string', 'max:20'],
            'alamat' => ['nullable', 'string', 'max:500'],
        ]));

        return back()->with('sukses', 'Profil berhasil diperbarui.');
    }

    public function password(Request $request)
    {
        $data = $request->validate([
            'password_lama' => ['required', 'current_password'],
            'password' => ['required', 'confirmed', Password::min(8)],
        ], [], ['password_lama' => 'kata sandi lama']);
        auth()->user()->update(['password' => $data['password']]);

        return back()->with('sukses', 'Kata sandi berhasil diganti.');
    }

    /** C5: pemberitahuan otomatis dari riwayat status pesanan & booking milik pelanggan */
    public function notifikasi()
    {
        $id = auth()->id();
        $pesanan = RiwayatStatusPesanan::with('pesanan')->whereHas('pesanan', fn ($q) => $q->where('pengguna_id', $id))
            ->latest()->take(30)->get()->map(fn ($r) => (object) [
                'waktu' => $r->created_at, 'jenis' => 'pesanan', 'nomor' => $r->pesanan->nomor_pesanan,
                'status' => $r->status_akhir, 'label' => \App\Models\Pesanan::STATUS[$r->status_akhir] ?? $r->status_akhir,
                'catatan' => $r->catatan, 'url' => route('akun.pesanan.show', $r->pesanan->nomor_pesanan),
            ]);
        $booking = RiwayatStatusBooking::with('booking')->whereHas('booking', fn ($q) => $q->where('pengguna_id', $id))
            ->latest()->take(30)->get()->map(fn ($r) => (object) [
                'waktu' => $r->created_at, 'jenis' => 'booking', 'nomor' => $r->booking->nomor_booking,
                'status' => $r->status_akhir, 'label' => \App\Models\Booking::STATUS[$r->status_akhir] ?? $r->status_akhir,
                'catatan' => $r->catatan, 'url' => route('akun.booking.show', $r->booking->nomor_booking),
            ]);
        $notifikasi = $pesanan->concat($booking)->sortByDesc('waktu')->values();

        return view('toko.akun.notifikasi', compact('notifikasi'));
    }
}
