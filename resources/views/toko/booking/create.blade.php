@extends('layouts.toko')
@section('title', 'Booking Pemasangan')
@section('breadcrumb', 'Booking Pemasangan')
@section('breadcrumb-items')<li><a href="{{ route('layanan') }}">Layanan</a></li><li class="active">Booking</li>@endsection

@section('content')
<div class="section pt-4">
    <div class="container">
        @guest
            <div class="alert alert-info alert-el"><i class="fa-solid fa-circle-info"></i> Anda bisa melihat jadwal & antrean montir. Untuk mengirim booking, silakan <a href="{{ route('login') }}" class="fw-bold text-red">masuk</a> atau <a href="{{ route('register') }}" class="fw-bold text-red">daftar</a> terlebih dahulu.</div>
        @endguest
        <form method="POST" action="{{ route('booking.store') }}" id="formJadwal">
            @csrf
            <div class="row g-4">
                <div class="col-lg-8">
                    <div class="el-card">
                        <h3 class="el-card-title"><span><span class="text-red">01.</span> Pilih jasa pemasangan</span></h3>
                        @php($jasaDipilih = (array) old('jasa', request('jasa') ? [request('jasa')] : []))
                        @foreach($kategoriJasa as $kj)
                            @continue($kj->jasa->isEmpty())
                            <p class="small fw-bold text-uppercase text-muted-el mb-2 mt-2">{{ $kj->nama }}</p>
                            <div class="row g-2">
                                @foreach($kj->jasa as $j)
                                    <div class="col-md-6">
                                        <label class="jasa-option h-100">
                                            <input type="checkbox" name="jasa[]" value="{{ $j->id }}" data-durasi="{{ $j->durasi_menit }}" data-harga="{{ (int) $j->harga }}" data-nama="{{ $j->nama }}" data-konfirmasi="{{ $j->perlu_konfirmasi_harga || ! $j->harga ? 1 : 0 }}" @checked(in_array($j->id, $jasaDipilih))>
                                            <span class="flex-grow-1">
                                                <b class="small text-uppercase d-block">{{ $j->nama }}</b>
                                                <small class="text-muted-el d-block">{{ \Illuminate\Support\Str::limit($j->deskripsi, 70) }}</small>
                                                <small><span class="text-red fw-bold">{{ $j->harga ? rupiah($j->harga) : 'Harga dikonfirmasi' }}</span> · ± {{ $j->durasi_menit }} mnt</small>
                                            </span>
                                        </label>
                                    </div>
                                @endforeach
                            </div>
                        @endforeach
                    </div>

                    <div class="el-card">
                        <h3 class="el-card-title"><span><span class="text-red">02.</span> Kendaraan &amp; barang</span></h3>
                        @auth
                            @if($kendaraan->isEmpty())
                                <div class="alert alert-warning alert-el small">Anda belum mendaftarkan kendaraan. <a href="{{ route('akun.kendaraan.index') }}" class="fw-bold text-red">Tambah kendaraan</a> terlebih dahulu.</div>
                            @else
                                <select name="kendaraan_id" class="input-el mb-3" required>
                                    @foreach($kendaraan as $k)<option value="{{ $k->id }}" @selected(old('kendaraan_id') == $k->id)>{{ $k->label }}</option>@endforeach
                                </select>
                            @endif
                        @else
                            <p class="small text-muted-el">Kendaraan dipilih setelah masuk akun.</p>
                        @endauth
                        <label class="small fw-bold text-uppercase">Barang yang akan dipasang <span class="text-muted-el fw-normal text-lowercase">(jika membawa sendiri / sudah beli)</span></label>
                        <textarea name="info_barang_pelanggan" class="input-el" rows="2" placeholder="mis. Lampu LED H4 merek X, sudah dibeli di toko">{{ old('info_barang_pelanggan', $produkTerkait ? '1× '.$produkTerkait->nama.' (beli di Rifki Variasi)' : '') }}</textarea>
                        @if($produkTerkait)
                            <small class="text-muted-el">Belum membeli {{ $produkTerkait->nama }}? <a class="text-red fw-bold" href="{{ route('produk.show', $produkTerkait->slug) }}">Beli & pilih “Dipasang montir” saat checkout</a> agar barang & jadwal tergabung.</small>
                        @endif
                    </div>

                    <div class="el-card">
                        <h3 class="el-card-title"><span><span class="text-red">03.</span> Jadwal &amp; montir</span></h3>
                        @include('partials.pilih-jadwal')
                    </div>
                </div>

                <div class="col-lg-4">
                    <div class="order-summary position-sticky" style="top:20px">
                        <h3 class="text-uppercase" style="font-size:16px">Ringkasan Booking</h3>
                        <div id="ringkasJasa" class="small text-muted-el mb-2">Belum ada jasa dipilih.</div>
                        <div class="order-col"><span>Estimasi durasi</span><b id="ringkasDurasi">-</b></div>
                        <div class="order-col"><span>Jadwal</span><b id="ringkasJadwal">-</b></div>
                        <hr>
                        <div class="order-col"><b class="text-uppercase">Total jasa</b><span class="order-total" id="ringkasTotal">Rp0</span></div>
                        <small class="text-muted-el d-none" id="ringkasKonfirmasi"><i class="fa-solid fa-circle-info"></i> Sebagian harga akan dikonfirmasi admin.</small>
                        @auth
                            <button class="primary-btn w-100 mt-3" @disabled($kendaraan->isEmpty())><i class="fa-solid fa-calendar-check"></i> Kirim Booking</button>
                        @else
                            <a href="{{ route('login') }}" class="primary-btn w-100 mt-3">Masuk untuk Booking</a>
                        @endauth
                        <p class="small text-muted-el mt-3 mb-0">Setelah dikonfirmasi admin, Anda dapat memantau status: Menunggu → Dikerjakan → Pengecekan → Selesai.</p>
                    </div>
                </div>
            </div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
(function () {
    const form = document.getElementById('formJadwal');
    const rp = n => 'Rp' + n.toLocaleString('id-ID');
    function ringkas() {
        const dipilih = [...form.querySelectorAll('input[name="jasa[]"]:checked')];
        let total = 0, durasi = 0, konfirmasi = false;
        dipilih.forEach(c => { total += parseInt(c.dataset.harga); durasi += parseInt(c.dataset.durasi); if (c.dataset.konfirmasi === '1') konfirmasi = true; });
        document.getElementById('ringkasJasa').innerHTML = dipilih.length ? dipilih.map(c => '• ' + c.dataset.nama).join('<br>') : 'Belum ada jasa dipilih.';
        document.getElementById('ringkasDurasi').textContent = durasi ? '± ' + durasi + ' menit' : '-';
        document.getElementById('ringkasTotal').textContent = rp(total);
        document.getElementById('ringkasKonfirmasi').classList.toggle('d-none', !konfirmasi);
        const jam = form.querySelector('input[name="jam"]:checked');
        const tgl = document.getElementById('tanggal').value;
        document.getElementById('ringkasJadwal').textContent = jam ? new Date(tgl).toLocaleDateString('id-ID', {day: 'numeric', month: 'short'}) + ' · ' + jam.value : '-';
    }
    form.addEventListener('change', ringkas);
    form.addEventListener('ringkas', ringkas);
    ringkas();
})();
</script>
@endpush
