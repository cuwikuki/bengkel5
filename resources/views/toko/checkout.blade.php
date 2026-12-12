@extends('layouts.toko')
@section('title', 'Checkout')
@section('breadcrumb', 'Checkout')
@section('breadcrumb-items')<li><a href="{{ route('keranjang.index') }}">Keranjang</a></li><li class="active">Checkout</li>@endsection

@section('content')
<div class="section pt-4">
    <div class="container">
        <form method="POST" action="{{ route('checkout.store') }}" id="formJadwal" data-durasi-dasar="{{ \App\Models\JasaBooking::DURASI_PEMASANGAN_PRODUK }}">
            @csrf
            <div class="row g-4">
                <div class="col-lg-7">
                    <div class="el-card">
                        <h3 class="el-card-title"><span><span class="text-red">01.</span> Data pembeli</span></h3>
                        <div class="row g-3">
                            <div class="col-md-6"><label class="small fw-bold text-uppercase">Nama</label><input name="nama_pembeli" class="input-el" value="{{ old('nama_pembeli', $user->name) }}" required></div>
                            <div class="col-md-6"><label class="small fw-bold text-uppercase">No. WhatsApp</label><input name="telepon" class="input-el" value="{{ old('telepon', $user->telepon) }}" required></div>
                        </div>
                    </div>

                    <div class="el-card">
                        <h3 class="el-card-title"><span><span class="text-red">02.</span> Pemasangan</span></h3>
                        <div class="row g-2">
                            <div class="col-md-6">
                                <label class="jasa-option h-100"><input type="radio" name="metode_pemasangan" value="pasang_sendiri" @checked(old('metode_pemasangan', 'pasang_sendiri') === 'pasang_sendiri')>
                                    <span><b class="small text-uppercase d-block">Pasang sendiri</b><small class="text-muted-el">Barang diambil atau dikirim ke alamat Anda.</small></span></label>
                            </div>
                            <div class="col-md-6">
                                <label class="jasa-option h-100"><input type="radio" name="metode_pemasangan" value="jasa_montir" @checked(old('metode_pemasangan') === 'jasa_montir')>
                                    <span><b class="small text-uppercase d-block">Dipasang oleh montir</b><small class="text-muted-el">Pemasangan gratis. Pilih montir & jadwal sekarang.</small></span></label>
                            </div>
                        </div>

                        <div id="blokMontir" class="mt-3">
                            <label class="small fw-bold text-uppercase">Kendaraan</label>
                            @if($kendaraan->isEmpty())
                                <div class="small text-muted-el mb-3">Belum ada kendaraan tersimpan. <a href="{{ route('akun.kendaraan.index') }}" class="text-red fw-bold">Tambah kendaraan</a> (opsional).</div>
                            @else
                                <select name="kendaraan_id" class="input-el mb-3">
                                    @foreach($kendaraan as $k)<option value="{{ $k->id }}" @selected(old('kendaraan_id') == $k->id)>{{ $k->label }}</option>@endforeach
                                </select>
                            @endif
                            @include('partials.pilih-jadwal', ['tanggal' => now()->addDay()])
                            <p class="small fw-bold text-uppercase mb-2 mt-3">Jasa tambahan <span class="text-muted-el fw-normal text-lowercase">(opsional)</span></p>
                            <div class="row g-2 mb-3">
                                @foreach($jasa as $j)
                                    <div class="col-md-6">
                                        <label class="jasa-option h-100 mb-0">
                                            <input type="checkbox" name="jasa[]" value="{{ $j->id }}" data-durasi="{{ $j->durasi_menit }}" data-harga="{{ (int) $j->harga }}" @checked(in_array($j->id, (array) old('jasa', [])))>
                                            <span><b class="small d-block">{{ $j->nama }}</b><small><span class="text-red fw-bold">{{ $j->harga ? rupiah($j->harga) : 'Dikonfirmasi' }}</span> · ± {{ $j->durasi_menit }} mnt</small></span>
                                        </label>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    </div>

                    <div class="el-card" id="blokKirim">
                        <h3 class="el-card-title"><span><span class="text-red">03.</span> Pengiriman</span></h3>
                        @foreach(\App\Models\Pesanan::PENGIRIMAN as $k => $v)
                            @php($ong = $k === 'antar_toko' ? pengaturan('ongkir_antar_toko') : ($k === 'ekspedisi' ? pengaturan('ongkir_ekspedisi') : 0))
                            <label class="jasa-option"><input type="radio" name="metode_pengiriman" value="{{ $k }}" data-ongkir="{{ (int) $ong }}" @checked(old('metode_pengiriman', 'ambil_di_toko') === $k)>
                                <span class="flex-grow-1 d-flex justify-content-between"><b class="small">{{ $v }}</b><span class="small">{{ $ong ? rupiah($ong) : 'Gratis' }}</span></span></label>
                        @endforeach
                        <div id="blokAlamat" class="mt-2">
                            <label class="small fw-bold text-uppercase">Alamat pengiriman</label>
                            <textarea name="alamat_pengiriman" class="input-el" rows="2">{{ old('alamat_pengiriman', $user->alamat) }}</textarea>
                        </div>
                    </div>

                    <div class="el-card">
                        <h3 class="el-card-title"><span><span class="text-red">04.</span> Pembayaran</span></h3>
                        <label class="jasa-option"><input type="radio" name="metode_bayar" value="simulasi_transfer" @checked(old('metode_bayar', 'simulasi_transfer') === 'simulasi_transfer')>
                            <span><b class="small d-block">Transfer Bank (simulasi)</b><small class="text-muted-el">{{ pengaturan('rekening_transfer') }}</small></span></label>
                        <label class="jasa-option"><input type="radio" name="metode_bayar" value="bayar_di_bengkel" @checked(old('metode_bayar') === 'bayar_di_bengkel')>
                            <span><b class="small d-block">Bayar di bengkel (cash / transfer)</b><small class="text-muted-el">Untuk ambil di toko atau dipasang montir.</small></span></label>
                        <textarea name="catatan" class="input-el mt-2" rows="2" placeholder="Catatan untuk admin (opsional)">{{ old('catatan') }}</textarea>
                    </div>
                </div>

                <div class="col-lg-5">
                    <div class="order-summary position-sticky" style="top:20px">
                        <h3 class="text-uppercase text-center" style="font-size:16px">Pesanan Anda</h3>
                        <div class="order-col small text-uppercase fw-bold border-bottom"><span>Produk</span><span>Total</span></div>
                        @foreach($item as $i)
                            <div class="order-col small"><span>{{ $i->jumlah }}× {{ $i->produk->nama }}</span><span class="text-nowrap">{{ rupiah($i->jumlah * $i->produk->harga) }}</span></div>
                        @endforeach
                        <hr class="my-2">
                        <div class="order-col"><span>Subtotal produk</span><b>{{ rupiah($subtotal) }}</b></div>
                        <div class="order-col" id="barisPasang"><span>Pemasangan produk</span><b>Gratis</b></div>
                        <div class="order-col"><span>Jasa tambahan</span><b id="totJasa">Rp0</b></div>
                        <div class="order-col"><span>Ongkos kirim</span><b id="totOngkir">Rp0</b></div>
                        <hr class="my-2">
                        <div class="order-col"><b class="text-uppercase">Total</b><span class="order-total" id="totAll">{{ rupiah($subtotal) }}</span></div>
                        <button class="primary-btn w-100 mt-3"><i class="fa-solid fa-lock"></i> Buat Pesanan</button>
                        <p class="small text-muted-el mt-3 mb-0"><i class="fa-solid fa-shield-halved text-red"></i> Stok langsung diamankan saat pesanan dibuat. Pesanan dapat dibatalkan sebelum diproses.</p>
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
    const subtotal = {{ (int) $subtotal }};
    const rp = n => 'Rp' + n.toLocaleString('id-ID');
    function hitung() {
        const montir = form.querySelector('input[name="metode_pemasangan"]:checked').value === 'jasa_montir';
        document.getElementById('blokMontir').style.display = montir ? '' : 'none';
        document.getElementById('barisPasang').style.display = montir ? '' : 'none';
        document.getElementById('blokKirim').style.display = montir ? 'none' : '';
        const kirim = form.querySelector('input[name="metode_pengiriman"]:checked');
        document.getElementById('blokAlamat').style.display = (!montir && kirim && kirim.value !== 'ambil_di_toko') ? '' : 'none';
        let jasa = 0;
        if (montir) form.querySelectorAll('input[name="jasa[]"]:checked').forEach(c => jasa += parseInt(c.dataset.harga));
        const ongkir = (!montir && kirim) ? parseInt(kirim.dataset.ongkir) : 0;
        document.getElementById('totJasa').textContent = rp(jasa);
        document.getElementById('totOngkir').textContent = rp(ongkir);
        document.getElementById('totAll').textContent = rp(subtotal + jasa + ongkir);
    }
    form.addEventListener('change', hitung);
    hitung();
})();
</script>
@endpush
