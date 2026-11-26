<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Services\Aktivitas;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;

class PenggunaController extends Controller
{
    public function index(Request $request)
    {
        $tab = $request->input('tab', 'pelanggan');
        $staf = User::whereIn('peran', ['owner', 'admin'])->orderBy('peran', 'desc')->orderBy('name')->get();
        $pelanggan = User::where('peran', 'pelanggan')->where('email', '!=', 'umum@rifki.test')
            ->withCount(['pesanan', 'booking', 'kendaraan'])
            ->withSum(['pesanan as total_belanja' => fn ($q) => $q->where('status_pembayaran', 'lunas')], 'total_bayar')
            ->when($request->filled('q'), fn ($q) => $q->where(fn ($w) => $w->where('name', 'like', '%'.$request->q.'%')->orWhere('email', 'like', '%'.$request->q.'%')->orWhere('telepon', 'like', '%'.$request->q.'%')))
            ->latest()->paginate(15)->withQueryString();

        return view('admin.pengguna', compact('tab', 'staf', 'pelanggan'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'email' => ['required', 'email', 'unique:users,email'],
            'telepon' => ['nullable', 'string', 'max:20'],
            'password' => ['required', Password::min(8)],
        ]);
        $u = User::create($data + ['peran' => 'admin', 'aktif' => true]);
        Aktivitas::catat('tambah_admin', "Owner menambah akun admin {$u->name}", $u);

        return back()->with('sukses', "Akun admin <b>{$u->name}</b> dibuat.");
    }

    public function update(Request $request, User $pengguna)
    {
        abort_unless($pengguna->peran === 'admin', 403, 'Owner hanya dapat mengelola akun Admin.');
        $data = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'email' => ['required', 'email', Rule::unique('users')->ignore($pengguna->id)],
            'telepon' => ['nullable', 'string', 'max:20'],
            'password' => ['nullable', Password::min(8)],
        ]);
        if (empty($data['password'])) {
            unset($data['password']);
        }
        $pengguna->update($data + ['aktif' => $request->boolean('aktif')]);
        Aktivitas::catat('ubah_admin', "Owner mengubah akun admin {$pengguna->name}", $pengguna);

        return back()->with('sukses', 'Akun admin diperbarui.');
    }

    public function destroy(User $pengguna)
    {
        abort_unless($pengguna->peran === 'admin', 403);
        $pengguna->update(['aktif' => false]);
        $pengguna->delete();
        Aktivitas::catat('hapus_admin', "Owner menghapus akun admin {$pengguna->name}");

        return back()->with('sukses', 'Akun admin dihapus.');
    }
}
