<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\PengaturanBisnis;
use App\Services\Aktivitas;
use Illuminate\Http\Request;

class PengaturanController extends Controller
{
    public function index()
    {
        return view('admin.pengaturan', ['p' => PengaturanBisnis::semua()]);
    }

    public function update(Request $request)
    {
        $data = $request->validate([
            'nama_bengkel' => ['required', 'string', 'max:100'],
            'tagline' => ['nullable', 'string', 'max:150'],
            'alamat' => ['required', 'string', 'max:300'],
            'telepon' => ['required', 'string', 'max:30'],
            'whatsapp' => ['required', 'regex:/^62[0-9]{8,14}$/'],
            'email' => ['nullable', 'email'],
            'jam_buka' => ['required', 'date_format:H:i'],
            'jam_tutup' => ['required', 'date_format:H:i', 'after:jam_buka'],
            'jam_buka_minggu' => ['nullable', 'date_format:H:i', 'before:jam_tutup'],
            'durasi_slot_menit' => ['required', 'integer', 'in:30,60,90,120'],
            'hari_libur' => ['nullable', 'string', 'max:100'],
            'ongkir_antar_toko' => ['required', 'integer', 'min:0'],
            'ongkir_ekspedisi' => ['required', 'integer', 'min:0'],
            'rekening_transfer' => ['required', 'string', 'max:150'],
            'batas_pembatalan_jam' => ['required', 'integer', 'min:0', 'max:72'],
        ], ['whatsapp.regex' => 'Nomor WhatsApp diawali 62, contoh 6281234567890.']);
        PengaturanBisnis::simpan($data);
        Aktivitas::catat('ubah_pengaturan', 'Memperbarui pengaturan bisnis');

        return back()->with('sukses', 'Pengaturan disimpan.');
    }
}
