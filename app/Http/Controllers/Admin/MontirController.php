<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Montir;
use App\Services\Aktivitas;
use Illuminate\Http\Request;

class MontirController extends Controller
{
    public function index()
    {
        $montir = Montir::orderByDesc('aktif')->orderBy('nama')->get()->map(function ($m) {
            $m->antrean_hari_ini = Booking::aktif()->where('montir_id', $m->id)->whereDate('jadwal_mulai', today())->count();
            $m->selesai_bulan_ini = Booking::where('montir_id', $m->id)->where('status', 'selesai')->where('jadwal_mulai', '>=', now()->startOfMonth())->count();
            $m->sedang = Booking::with('kendaraan')->where('montir_id', $m->id)->where('status', 'sedang_dikerjakan')->first();

            return $m;
        });

        return view('admin.montir', compact('montir'));
    }

    private function data(Request $r): array
    {
        $d = $r->validate(['nama' => ['required', 'string', 'max:100'], 'telepon' => ['nullable', 'string', 'max:20'], 'spesialisasi' => ['nullable', 'string', 'max:150']]);
        $d['aktif'] = $r->boolean('aktif');

        return $d;
    }

    public function create() { return redirect()->route('admin.montir.index'); }

    public function edit(Montir $montir) { return redirect()->route('admin.montir.index'); }

    public function store(Request $r)
    {
        $m = Montir::create($this->data($r));
        Aktivitas::catat('tambah_montir', "Menambah montir {$m->nama}", $m);

        return back()->with('sukses', 'Montir ditambahkan.');
    }

    public function update(Request $r, Montir $montir)
    {
        $montir->update($this->data($r));

        return back()->with('sukses', 'Data montir diperbarui.');
    }

    public function destroy(Montir $montir)
    {
        $montir->update(['aktif' => false]);
        $montir->delete();

        return back()->with('sukses', 'Montir dihapus.');
    }
}
