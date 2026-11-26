<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Services\Aktivitas;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rules\Password;

class AuthController extends Controller
{
    public function formMasuk()
    {
        return view('toko.auth.masuk');
    }

    public function masuk(Request $request)
    {
        $data = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ]);

        if (! Auth::attempt($data, $request->boolean('ingat'))) {
            return back()->withErrors(['email' => 'Email atau kata sandi salah.'])->onlyInput('email');
        }

        $user = Auth::user();
        if (! $user->aktif) {
            Auth::logout();

            return back()->withErrors(['email' => 'Akun Anda dinonaktifkan. Hubungi admin bengkel.'])->onlyInput('email');
        }

        $request->session()->regenerate();
        if ($user->isStaf()) {
            Aktivitas::catat('masuk', "{$user->name} masuk ke panel {$user->peran}");

            return redirect()->intended(route('admin.dashboard'));
        }

        return redirect()->intended(route('beranda'))->with('sukses', "Selamat datang kembali, {$user->name}!");
    }

    public function formDaftar()
    {
        return view('toko.auth.daftar');
    }

    public function daftar(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'email' => ['required', 'email', 'max:150', 'unique:users,email'],
            'telepon' => ['required', 'string', 'max:20'],
            'password' => ['required', 'confirmed', Password::min(8)],
        ]);

        $user = User::create($data + ['peran' => 'pelanggan', 'aktif' => true]);
        Auth::login($user);
        $request->session()->regenerate();

        return redirect()->route('akun.kendaraan.index')
            ->with('sukses', 'Akun berhasil dibuat! Tambahkan kendaraan Anda agar kami bisa merekomendasikan produk yang cocok.');
    }

    public function keluar(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('beranda');
    }
}
