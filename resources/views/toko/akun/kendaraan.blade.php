@extends('toko.akun._layout')
@section('title', 'Kendaraan Saya')
@section('akun')
<div class="row g-3">
    <div class="col-lg-5">
        <div class="el-card">
            <h3 class="el-card-title">Tambah Kendaraan</h3>
            <form method="POST" action="{{ route('akun.kendaraan.store') }}">@csrf
                <div class="mb-2"><label class="small fw-bold text-uppercase">Merek</label>
                    <input name="merek" class="input-el" list="daftarMerek" value="{{ old('merek') }}" placeholder="Honda, Yamaha, Toyota..." required>
                    <datalist id="daftarMerek">@foreach(['Honda','Yamaha','Suzuki','Kawasaki','Toyota','Daihatsu','Mitsubishi','Nissan','Wuling','Hyundai'] as $m)<option value="{{ $m }}">@endforeach</datalist>
                </div>
                <div class="mb-2"><label class="small fw-bold text-uppercase">Model / Tipe</label><input name="model" class="input-el" value="{{ old('model') }}" placeholder="Vario 160, Avanza, NMAX..." required></div>
                <div class="row g-2 mb-2">
                    <div class="col"><label class="small fw-bold text-uppercase">Tahun</label><input type="number" name="tahun" class="input-el" value="{{ old('tahun') }}"></div>
                    <div class="col"><label class="small fw-bold text-uppercase">Plat Nomor</label><input name="plat_nomor" class="input-el" value="{{ old('plat_nomor') }}" placeholder="BM 1234 XX"></div>
                </div>
                <button class="primary-btn btn-sm-el w-100 mt-2">Simpan Kendaraan</button>
            </form>
        </div>
    </div>
    <div class="col-lg-7">
        <div class="el-card">
            <h3 class="el-card-title">Kendaraan Terdaftar</h3>
            @forelse($kendaraan as $k)
                <div class="border p-3 mb-2">
                    <div class="d-flex justify-content-between align-items-center gap-2">
                        <div class="d-flex gap-3 align-items-center">
                            <div class="fb-icon" style="width:44px;height:44px;border-radius:50%;background:var(--el-dark-2);color:#fff;display:flex;align-items:center;justify-content:center"><i class="fa-solid fa-car-side"></i></div>
                            <div><b class="text-uppercase small">{{ $k->merek }} {{ $k->model }}</b><br><small class="text-muted-el">{{ $k->tahun ?: '-' }} · {{ $k->plat_nomor ?: 'tanpa plat' }}</small></div>
                        </div>
                        <div class="d-flex gap-1">
                            <a href="{{ route('produk.index', ['kendaraan_id' => $k->id]) }}" class="btn btn-sm btn-light" title="Produk yang cocok"><i class="fa-solid fa-magnifying-glass"></i></a>
                            <button class="btn btn-sm btn-light" data-bs-toggle="collapse" data-bs-target="#edit{{ $k->id }}" title="Ubah"><i class="fa-solid fa-pen"></i></button>
                            <form method="POST" action="{{ route('akun.kendaraan.destroy', $k) }}" onsubmit="return confirm('Hapus kendaraan ini?')">@csrf @method('DELETE')
                                <button class="btn btn-sm btn-light text-danger" title="Hapus"><i class="fa-solid fa-trash"></i></button>
                            </form>
                        </div>
                    </div>
                    <div class="collapse mt-3" id="edit{{ $k->id }}">
                        <form method="POST" action="{{ route('akun.kendaraan.update', $k) }}" class="row g-2">@csrf @method('PUT')
                            <div class="col-6"><input name="merek" class="input-el" value="{{ $k->merek }}" required></div>
                            <div class="col-6"><input name="model" class="input-el" value="{{ $k->model }}" required></div>
                            <div class="col-4"><input name="tahun" type="number" class="input-el" value="{{ $k->tahun }}"></div>
                            <div class="col-5"><input name="plat_nomor" class="input-el" value="{{ $k->plat_nomor }}"></div>
                            <div class="col-3"><button class="primary-btn btn-sm-el w-100">Simpan</button></div>
                        </form>
                    </div>
                </div>
            @empty
                <div class="empty-state py-4"><i class="fa-solid fa-car-side"></i><p class="mb-0">Belum ada kendaraan. Tambahkan untuk mendapatkan rekomendasi produk yang cocok.</p></div>
            @endforelse
        </div>
    </div>
</div>
@endsection
