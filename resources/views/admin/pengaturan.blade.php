@extends('layouts.admin')
@section('title', 'Pengaturan')
@section('content')
<form method="POST" action="{{ route('admin.pengaturan.update') }}">
    @csrf @method('PUT')
    <div class="row g-3">
        <div class="col-xl-6">
            <div class="hz-card h-100 mb-0">
                <h4 class="hz-card-title mb-3">Profil Bengkel</h4>
                <div class="row g-3">
                    <div class="col-md-6"><label class="form-label-hz">Nama bengkel</label><input name="nama_bengkel" class="form-control-hz" value="{{ old('nama_bengkel', $p['nama_bengkel']) }}"></div>
                    <div class="col-md-6"><label class="form-label-hz">Tagline</label><input name="tagline" class="form-control-hz" value="{{ old('tagline', $p['tagline']) }}"></div>
                    <div class="col-12"><label class="form-label-hz">Alamat</label><input name="alamat" class="form-control-hz" value="{{ old('alamat', $p['alamat']) }}"></div>
                    <div class="col-md-4"><label class="form-label-hz">Telepon</label><input name="telepon" class="form-control-hz" value="{{ old('telepon', $p['telepon']) }}"></div>
                    <div class="col-md-4"><label class="form-label-hz">WhatsApp</label><input name="whatsapp" class="form-control-hz" value="{{ old('whatsapp', $p['whatsapp']) }}"><div class="hz-help">Format 62xxxx</div></div>
                    <div class="col-md-4"><label class="form-label-hz">Email</label><input name="email" class="form-control-hz" value="{{ old('email', $p['email']) }}"></div>
                    <div class="col-12"><label class="form-label-hz">Rekening transfer</label><input name="rekening_transfer" class="form-control-hz" value="{{ old('rekening_transfer', $p['rekening_transfer']) }}"></div>
                </div>
            </div>
        </div>
        <div class="col-xl-6">
            <div class="hz-card h-100 mb-0">
                <h4 class="hz-card-title mb-3">Operasional &amp; Booking</h4>
                <div class="row g-3">
                    <div class="col-md-4"><label class="form-label-hz">Jam buka</label><input type="time" name="jam_buka" class="form-control-hz" value="{{ old('jam_buka', $p['jam_buka']) }}"></div>
                    <div class="col-md-4"><label class="form-label-hz">Jam tutup</label><input type="time" name="jam_tutup" class="form-control-hz" value="{{ old('jam_tutup', $p['jam_tutup']) }}"></div>
                    <div class="col-md-4"><label class="form-label-hz">Interval slot</label>
                        <select name="durasi_slot_menit" class="form-select-hz">@foreach([30, 60, 90, 120] as $d)<option value="{{ $d }}" @selected(old('durasi_slot_menit', $p['durasi_slot_menit']) == $d)>{{ $d }} menit</option>@endforeach</select></div>
                    <div class="col-12"><label class="form-label-hz">Jam buka hari Minggu</label><input type="time" name="jam_buka_minggu" class="form-control-hz" value="{{ old('jam_buka_minggu', $p['jam_buka_minggu']) }}"><div class="hz-help">Kosongkan bila sama dengan jam buka biasa.</div></div>
                    <div class="col-md-6"><label class="form-label-hz">Hari libur</label><input name="hari_libur" class="form-control-hz" value="{{ old('hari_libur', $p['hari_libur']) }}"><div class="hz-help">Pisahkan koma, mis. Minggu, Jumat</div></div>
                    <div class="col-md-6"><label class="form-label-hz">Batas pembatalan booking (jam)</label><input type="number" name="batas_pembatalan_jam" class="form-control-hz" value="{{ old('batas_pembatalan_jam', $p['batas_pembatalan_jam']) }}" min="0"></div>
                    <div class="col-md-6"><label class="form-label-hz">Ongkir antar karyawan</label><input type="number" name="ongkir_antar_toko" class="form-control-hz" value="{{ old('ongkir_antar_toko', $p['ongkir_antar_toko']) }}" step="1000"></div>
                    <div class="col-md-6"><label class="form-label-hz">Ongkir ekspedisi (flat)</label><input type="number" name="ongkir_ekspedisi" class="form-control-hz" value="{{ old('ongkir_ekspedisi', $p['ongkir_ekspedisi']) }}" step="1000"></div>
                </div>
            </div>
        </div>
    </div>
    <div class="text-end mt-3"><button class="btn-hz"><i class="fa-solid fa-floppy-disk"></i> Simpan Pengaturan</button></div>
</form>
@endsection
