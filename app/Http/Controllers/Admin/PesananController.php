<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Pesanan;
use App\Services\Aktivitas;
use App\Services\PesananService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class PesananController extends Controller
{
    public function index(Request $request)
    {
        $query = Pesanan::with(['pengguna', 'item', 'pembayaran'])
            ->when($request->filled('q'), fn ($q) => $q->where(fn ($w) => $w->where('nomor_pesanan', 'like', '%'.$request->q.'%')->orWhere('nama_pembeli', 'like', '%'.$request->q.'%')))
            ->when($request->filled('status'), fn ($q) => $q->where('status', $request->status))
            ->when($request->filled('sumber'), fn ($q) => $q->where('sumber', $request->sumber))
            ->when($request->filled('dari'), fn ($q) => $q->whereDate('created_at', '>=', $request->dari))
            ->when($request->filled('sampai'), fn ($q) => $q->whereDate('created_at', '<=', $request->sampai));

        $pesanan = $query->latest()->paginate(15)->withQueryString();
        $hitung = Pesanan::selectRaw('status, COUNT(*) as n')->groupBy('status')->pluck('n', 'status');

        return view('admin.pesanan.index', compact('pesanan', 'hitung'));
    }

    public function show(Pesanan $pesanan)
    {
        $pesanan->load(['pengguna', 'item.produk.kategori', 'item.produk.gambarUtama', 'riwayat.pengubah', 'pembayaran.verifikator', 'booking.montir', 'booking.jasa']);

        return view('admin.pesanan.show', compact('pesanan'));
    }

    /** C6: admin memperbarui status pesanan & nomor resi */
    public function status(Request $request, Pesanan $pesanan)
    {
        $data = $request->validate([
            'status' => ['required', Rule::in(array_keys(Pesanan::STATUS))],
            'kurir' => ['nullable', 'required_if:status,dikirim', 'string', 'max:50'],
            'nomor_resi' => ['nullable', 'string', 'max:100'],
            'catatan' => ['nullable', 'string', 'max:300'],
        ]);
        if ($pesanan->status === 'dibatalkan' || ($pesanan->status === 'selesai' && $data['status'] !== 'selesai')) {
            return back()->with('error', 'Pesanan yang sudah selesai/dibatalkan tidak dapat diubah lagi.');
        }

        DB::transaction(function () use ($pesanan, $data) {
            if (isset($data['kurir']) || isset($data['nomor_resi'])) {
                $pesanan->update(['kurir' => $data['kurir'] ?? $pesanan->kurir, 'nomor_resi' => $data['nomor_resi'] ?? $pesanan->nomor_resi]);
            }
            // Pembayaran di tempat / konfirmasi manual → tandai lunas
            if (in_array($data['status'], ['pembayaran_dikonfirmasi', 'diproses', 'dikirim', 'siap', 'selesai']) && $pesanan->status_pembayaran !== 'lunas') {
                $pesanan->update(['status_pembayaran' => 'lunas']);
                $pesanan->pembayaran?->update(['status' => 'lunas', 'dibayar_pada' => $pesanan->pembayaran->dibayar_pada ?? now(), 'diverifikasi_oleh' => auth()->id(), 'diverifikasi_pada' => now()]);
            }
            $catatan = $data['catatan'] ?? null;
            if ($data['status'] === 'dikirim' && ! empty($data['nomor_resi'])) {
                $catatan = trim('Resi '.$data['kurir'].' '.$data['nomor_resi'].'. '.$catatan);
            }
            PesananService::ubahStatus($pesanan, $data['status'], $catatan);
        });
        Aktivitas::catat('ubah_status_pesanan', "Pesanan {$pesanan->nomor_pesanan} → ".Pesanan::STATUS[$data['status']], $pesanan);

        return back()->with('sukses', 'Status pesanan diperbarui menjadi <b>'.Pesanan::STATUS[$data['status']].'</b>.');
    }
}
