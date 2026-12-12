@extends('layouts.admin')
@section('title', 'Kasir')
@section('content')
<div class="row g-3">
    <div class="col-xl-8">
        <div class="hz-card">
            <div class="hz-card-header">
                <div><h4 class="hz-card-title">Pilih Produk</h4><p class="hz-card-sub">Klik produk untuk menambah ke transaksi. Stok berkurang otomatis setelah transaksi disimpan.</p></div>
                <div class="d-flex gap-2">
                    <input id="cariPos" class="form-control-hz sm" placeholder="Cari / scan nama..." style="width:200px" autofocus>
                    <select id="katPos" class="form-select-hz sm" style="width:170px"><option value="">Semua kategori</option>@foreach($kategori as $k)<option value="{{ $k->id }}">{{ $k->nama }}</option>@endforeach</select>
                </div>
            </div>
            <div class="row g-2" id="gridPos" style="max-height:640px;overflow:auto">
                @foreach($produk as $p)
                    <div class="col-xxl-3 col-lg-4 col-6 pos-col" data-nama="{{ strtolower($p->nama.' '.$p->merek) }}" data-kat="{{ $p->kategori_id }}">
                        <div class="pos-item {{ $p->stok <= 0 ? 'disabled' : '' }}" data-id="{{ $p->id }}" data-nama="{{ $p->nama }}" data-harga="{{ (int) $p->harga }}" data-stok="{{ $p->stok }}">
                            <div class="d-flex gap-2 align-items-center mb-2">
                                @include('partials.hz-thumb', ['produk' => $p])
                                <div class="overflow-hidden"><b class="d-block text-truncate small">{{ $p->nama }}</b><small class="text-hz-gray">{{ $p->merek }}</small></div>
                            </div>
                            <div class="d-flex justify-content-between align-items-center">
                                <b class="text-brand">{{ rupiah($p->harga) }}</b>
                                <span class="hz-badge {{ $p->stok == 0 ? 'danger' : ($p->stok <= $p->stok_minimum ? 'warning' : 'success') }}">{{ $p->stok }}</span>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
    <div class="col-xl-4">
        <form method="POST" action="{{ route('admin.kasir.store') }}" id="formKasir" class="hz-card position-sticky" style="top:110px">
            @csrf
            <div class="hz-card-header mb-2"><h4 class="hz-card-title">Transaksi</h4><span class="text-hz-gray small">Hari ini: {{ $ringkas['jumlah'] }} trx · {{ rupiah($ringkas['total']) }}</span></div>
            <div id="keranjangPos" style="max-height:300px;overflow:auto"><div class="empty-hz py-3" id="posKosong"><i class="fa-solid fa-cart-shopping"></i><p class="mb-0">Belum ada item.</p></div></div>
            <div id="inputItem"></div>
            <div class="d-flex justify-content-between align-items-center mt-3"><span class="text-hz-gray fw-bold">TOTAL</span><span class="fs-3 fw-bold text-brand" id="posTotal">Rp0</span></div>
            <div class="mt-2"><label class="form-label-hz">Email pelanggan (opsional)</label><input type="email" name="email_pelanggan" class="form-control-hz sm" placeholder="Kosongkan untuk Pelanggan Umum" value="{{ old('email_pelanggan') }}">
                <div class="hz-help">Diisi agar transaksi masuk ke riwayat pesanan pelanggan.</div></div>
            <div class="mt-2"><label class="form-label-hz">Metode bayar</label>
                <div class="d-flex gap-2">
                    @foreach(['tunai' => 'Tunai', 'transfer' => 'Transfer', 'qris' => 'QRIS'] as $k => $v)
                        <input type="radio" class="btn-check" name="metode" id="m{{ $k }}" value="{{ $k }}" @checked($k === old('metode', 'tunai'))><label class="btn-hz-light sm flex-fill justify-content-center" for="m{{ $k }}">{{ $v }}</label>
                    @endforeach
                </div>
            </div>
            <div class="mt-2" id="blokTunai"><label class="form-label-hz">Uang diterima</label><input type="number" name="dibayar" id="dibayar" class="form-control-hz" min="0" step="1000" value="{{ old('dibayar') }}">
                <div class="d-flex justify-content-between mt-1 small"><span class="text-hz-gray">Kembalian</span><b id="kembali">Rp0</b></div></div>
            <button class="btn-hz w-100 justify-content-center mt-3" id="btnSimpan" disabled><i class="fa-solid fa-check"></i> Simpan Transaksi</button>
        </form>
    </div>
</div>

<div class="hz-card">
    <h4 class="hz-card-title mb-3">Transaksi Kasir Terakhir</h4>
    <table class="hz-table compact">
        <thead><tr><th>No.</th><th>Waktu</th><th>Pembeli</th><th>Item</th><th class="text-end">Total</th></tr></thead>
        <tbody>@foreach($riwayat as $r)<tr><td><a href="{{ route('admin.pesanan.show', $r) }}">{{ $r->nomor_pesanan }}</a></td><td class="fw-500">{{ tgl($r->created_at, 'd M H:i') }}</td><td>{{ $r->nama_pembeli }}</td><td class="fw-500 small">{{ $r->item->map(fn($i) => $i->jumlah.'× '.$i->nama_produk)->implode(', ') }}</td><td class="text-end">{{ rupiah($r->total_bayar) }}</td></tr>@endforeach</tbody>
    </table>
</div>

@if($struk)
<div class="modal fade" id="modalStruk" tabindex="-1"><div class="modal-dialog modal-sm"><div class="modal-content rounded-4 border-0">
    <div class="modal-body" id="areaStruk" style="font-family:monospace;font-size:12px">
        <div class="text-center"><b style="font-size:15px">{{ strtoupper(pengaturan('nama_bengkel')) }}</b><br>{{ pengaturan('alamat') }}<br>{{ pengaturan('telepon') }}</div>
        <hr>{{ $struk->nomor_pesanan }}<br>{{ tgl($struk->created_at, 'd/m/Y H:i') }} · {{ auth()->user()->name }}<br>Pembeli: {{ $struk->nama_pembeli }}<hr>
        @foreach($struk->item as $i)<div>{{ $i->nama_produk }}</div><div class="d-flex justify-content-between"><span>{{ $i->jumlah }} x {{ number_format($i->harga_satuan, 0, ',', '.') }}</span><span>{{ number_format($i->subtotal, 0, ',', '.') }}</span></div>@endforeach
        <hr><div class="d-flex justify-content-between fw-bold"><span>TOTAL</span><span>{{ rupiah($struk->total_bayar) }}</span></div>
        <div>Bayar: {{ strtoupper($struk->pembayaran?->metode) }}</div>@if($struk->pembayaran?->catatan)<div>{{ $struk->pembayaran->catatan }}</div>@endif
        <hr><div class="text-center">Terima kasih!<br>Barang yang sudah dibeli<br>dapat dipasang di bengkel kami.</div>
    </div>
    <div class="modal-footer border-0"><button class="btn-hz-light sm" data-bs-dismiss="modal">Tutup</button><button class="btn-hz sm" onclick="cetak()"><i class="fa-solid fa-print"></i> Cetak</button></div>
</div></div></div>
@endif
@endsection

@push('scripts')
<script>
(function () {
    const keranjang = {};
    const rp = n => 'Rp' + n.toLocaleString('id-ID');
    const elK = document.getElementById('keranjangPos'), elIn = document.getElementById('inputItem');
    function total() { return Object.values(keranjang).reduce((t, i) => t + i.harga * i.qty, 0); }
    function render() {
        const items = Object.values(keranjang);
        document.getElementById('posKosong').style.display = items.length ? 'none' : '';
        elK.querySelectorAll('.pos-cart-line').forEach(e => e.remove());
        elIn.innerHTML = '';
        items.forEach(i => {
            const d = document.createElement('div'); d.className = 'pos-cart-line';
            d.innerHTML = `<div class="flex-grow-1"><b class="small d-block">${i.nama}</b><small class="text-hz-gray">${rp(i.harga)}</small></div>
                <div class="qty-hz"><button type="button" data-d="-1" data-id="${i.id}">−</button><span>${i.qty}</span><button type="button" data-d="1" data-id="${i.id}">+</button></div>
                <b class="small" style="min-width:80px;text-align:right">${rp(i.harga * i.qty)}</b>`;
            elK.appendChild(d);
            elIn.insertAdjacentHTML('beforeend', `<input type="hidden" name="item[${i.id}]" value="${i.qty}">`);
        });
        document.getElementById('posTotal').textContent = rp(total());
        document.getElementById('btnSimpan').disabled = !items.length;
        kembalian();
    }
    function kembalian() {
        const b = parseInt(document.getElementById('dibayar').value || 0);
        const k = b - total();
        document.getElementById('kembali').textContent = b ? (k >= 0 ? rp(k) : 'kurang ' + rp(-k)) : 'Rp0';
        document.getElementById('kembali').className = k < 0 && b ? 'text-hz-red' : '';
    }
    document.getElementById('gridPos').addEventListener('click', e => {
        const it = e.target.closest('.pos-item'); if (!it) return;
        const id = it.dataset.id, stok = parseInt(it.dataset.stok);
        keranjang[id] = keranjang[id] || {id, nama: it.dataset.nama, harga: parseInt(it.dataset.harga), qty: 0, stok};
        if (keranjang[id].qty < stok) keranjang[id].qty++;
        render();
    });
    elK.addEventListener('click', e => {
        const b = e.target.closest('button[data-id]'); if (!b) return;
        const i = keranjang[b.dataset.id]; i.qty += parseInt(b.dataset.d);
        if (i.qty > i.stok) i.qty = i.stok;
        if (i.qty <= 0) delete keranjang[b.dataset.id];
        render();
    });
    document.getElementById('dibayar').addEventListener('input', kembalian);
    document.querySelectorAll('input[name=metode]').forEach(r => r.addEventListener('change', () => document.getElementById('blokTunai').style.display = r.value === 'tunai' && r.checked ? '' : (document.getElementById('mtunai').checked ? '' : 'none')));
    function saring() {
        const q = document.getElementById('cariPos').value.toLowerCase(), k = document.getElementById('katPos').value;
        document.querySelectorAll('.pos-col').forEach(c => c.style.display = (c.dataset.nama.includes(q) && (!k || c.dataset.kat === k)) ? '' : 'none');
    }
    document.getElementById('cariPos').addEventListener('input', saring);
    document.getElementById('katPos').addEventListener('change', saring);
    // Kembalikan isi kasir bila transaksi sebelumnya ditolak
    Object.entries(@json((object) old('item', []))).forEach(([id, qty]) => {
        const it = document.querySelector(`.pos-item[data-id="${id}"]`); if (!it) return;
        const stok = parseInt(it.dataset.stok), jml = Math.min(parseInt(qty), stok);
        if (jml > 0) keranjang[id] = {id, nama: it.dataset.nama, harga: parseInt(it.dataset.harga), qty: jml, stok};
    });
    if (!document.getElementById('mtunai').checked) document.getElementById('blokTunai').style.display = 'none';
    render();
    @if($struk) new bootstrap.Modal(document.getElementById('modalStruk')).show(); @endif
})();
function cetak() {
    const w = window.open('', '', 'width=320,height=600');
    w.document.write('<html><body style="font-family:monospace;font-size:12px">' + document.getElementById('areaStruk').innerHTML.replace(/class="d-flex justify-content-between[^"]*"/g, 'style="display:flex;justify-content:space-between"') + '</body></html>');
    w.document.close(); w.print();
}
</script>
@endpush
