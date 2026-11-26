<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Pembayaran;
use App\Services\Aktivitas;
use App\Services\PesananService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class PembayaranController extends Controller
{
    public function index(Request $request)
    {
        $tab = $request->input('tab', 'verifikasi');
        $pembayaran = Pembayaran::with(['pesanan.pengguna', 'booking.pengguna', 'verifikator'])
            ->when($tab === 'verifikasi', fn ($q) => $q->where('status', 'menunggu')->whereNotNull('dibayar_pada'))
            ->when($tab === 'menunggu', fn ($q) => $q->where('status', 'menunggu')->whereNull('dibayar_pada'))
            ->when($tab === 'lunas', fn ($q) => $q->where('status', 'lunas'))
            ->when($tab === 'gagal', fn ($q) => $q->where('status', 'gagal'))
            ->latest('updated_at')->paginate(15)->withQueryString();
        $hitung = [
            'verifikasi' => Pembayaran::where('status', 'menunggu')->whereNotNull('dibayar_pada')->count(),
            'menunggu' => Pembayaran::where('status', 'menunggu')->whereNull('dibayar_pada')->count(),
            'lunas' => Pembayaran::where('status', 'lunas')->count(),
            'gagal' => Pembayaran::where('status', 'gagal')->count(),
        ];

        return view('admin.pembayaran', compact('pembayaran', 'tab', 'hitung'));
    }

    public function verifikasi(Request $request, Pembayaran $pembayaran)
    {
        $data = $request->validate(['status' => ['required', Rule::in(['lunas', 'gagal'])], 'catatan' => ['nullable', 'string', 'max:300']]);

        DB::transaction(function () use ($pembayaran, $data) {
            $pembayaran->update(['status' => $data['status'], 'diverifikasi_oleh' => auth()->id(), 'diverifikasi_pada' => now(), 'catatan' => $data['catatan'] ?? $pembayaran->catatan]);
            if ($p = $pembayaran->pesanan) {
                if ($data['status'] === 'lunas') {
                    $p->update(['status_pembayaran' => 'lunas']);
                    if ($p->status === 'menunggu_pembayaran') {
                        PesananService::ubahStatus($p, 'pembayaran_dikonfirmasi', 'Pembayaran diverifikasi admin');
                    }
                } else {
                    // bukti tidak valid → pelanggan dapat mengirim ulang
                    $pembayaran->update(['status' => 'menunggu', 'dibayar_pada' => null, 'nomor_bukti' => null, 'catatan' => 'Ditolak: '.($data['catatan'] ?? 'bukti tidak valid')]);
                }
            }
        });
        Aktivitas::catat('verifikasi_pembayaran', 'Verifikasi pembayaran #'.$pembayaran->id.' → '.$data['status'], $pembayaran);

        return back()->with('sukses', $data['status'] === 'lunas' ? 'Pembayaran dinyatakan lunas.' : 'Pembayaran ditolak, pelanggan diminta mengirim ulang.');
    }
}
