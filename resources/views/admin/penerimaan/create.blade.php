@extends('layouts.admin')
@section('title', 'Catat Barang Masuk')
@section('content')
<form method="POST" action="{{ route('admin.penerimaan.store') }}" id="formTerima">
    @csrf
    <div class="row g-3">
        <div class="col-xl-4">
            <div class="hz-card">
                <h4 class="hz-card-title mb-1">Data Nota</h4>
                <p class="hz-card-sub mb-3">Cocokkan barang fisik dengan nota distributor sebelum disimpan.</p>
                <div class="mb-3"><label class="form-label-hz">Pemasok</label>
                    <select name="pemasok_id" class="form-select-hz" required>@foreach($pemasok as $p)<option value="{{ $p->id }}" @selected(old('pemasok_id') == $p->id)>{{ $p->nama }}</option>@endforeach</select>
                    <div class="hz-help">Belum ada? <a href="{{ route('admin.pemasok.index') }}">Tambah pemasok</a></div></div>
                <div class="mb-3"><label class="form-label-hz">Tanggal terima</label><input type="date" name="tanggal_terima" class="form-control-hz" value="{{ old('tanggal_terima', now()->toDateString()) }}" max="{{ now()->toDateString() }}" required></div>
                <div class="mb-3"><label class="form-label-hz">Nomor nota</label><input name="nomor_nota" class="form-control-hz" value="{{ old('nomor_nota') }}" placeholder="NOTA/..."></div>
                <div class="mb-3"><label class="form-label-hz">Catatan</label><textarea name="catatan" class="form-control-hz" rows="2" placeholder="Kondisi paket, ekspedisi, dll.">{{ old('catatan') }}</textarea></div>
                <div class="form-check form-switch"><input class="form-check-input" type="checkbox" name="perbarui_modal" value="1" id="pm" checked><label class="form-check-label fw-bold" for="pm">Perbarui harga modal produk</label></div>
            </div>
        </div>
        <div class="col-xl-8">
            <div class="hz-card">
                <div class="hz-card-header">
                    <h4 class="hz-card-title">Barang Diterima</h4>
                    <div class="d-flex gap-2">
                        <select id="pilihProduk" class="form-select-hz sm" style="width:300px">
                            <option value="">+ Pilih produk...</option>
                            @foreach($produk as $p)<option value="{{ $p->id }}" data-nama="{{ $p->nama }}" data-stok="{{ $p->stok }}" data-modal="{{ (int) $p->harga_modal }}">{{ $p->nama }} (stok {{ $p->stok }}){{ $p->stok <= $p->stok_minimum ? ' ⚠' : '' }}</option>@endforeach
                        </select>
                    </div>
                </div>
                <table class="hz-table">
                    <thead><tr><th>Produk</th><th style="width:100px">Jumlah</th><th style="width:150px">Harga modal</th><th>Pemeriksaan</th><th></th></tr></thead>
                    <tbody id="barisItem"><tr id="kosong"><td colspan="5" class="text-center text-hz-gray py-4">Pilih produk dari daftar di atas.</td></tr></tbody>
                </table>
                <div class="d-flex justify-content-between align-items-center mt-3">
                    <span class="text-hz-gray">Total unit masuk: <b class="text-hz-navy" id="totalUnit">0</b></span>
                    <button class="btn-hz"><i class="fa-solid fa-floppy-disk"></i> Simpan &amp; Tambah Stok</button>
                </div>
            </div>
        </div>
    </div>
</form>
@endsection
@push('scripts')
<script>
(function () {
    const sel = document.getElementById('pilihProduk'), body = document.getElementById('barisItem');
    let n = 0;
    function total() {
        let t = 0; body.querySelectorAll('.jml').forEach(i => t += parseInt(i.value || 0));
        document.getElementById('totalUnit').textContent = t;
        document.getElementById('kosong').style.display = body.querySelectorAll('tr.item').length ? 'none' : '';
    }
    sel.addEventListener('change', () => {
        const o = sel.selectedOptions[0]; if (!o.value) return;
        if (body.querySelector(`[data-id="${o.value}"]`)) { body.querySelector(`[data-id="${o.value}"] .jml`).focus(); sel.value = ''; return; }
        const i = n++;
        const tr = document.createElement('tr'); tr.className = 'item'; tr.dataset.id = o.value;
        tr.innerHTML = `<td>${o.dataset.nama}<span class="sub">stok sekarang ${o.dataset.stok}</span><input type="hidden" name="item[${i}][produk_id]" value="${o.value}"></td>
            <td><input type="number" class="form-control-hz sm jml" name="item[${i}][jumlah]" value="1" min="1" required></td>
            <td><input type="number" class="form-control-hz sm" name="item[${i}][harga_modal]" value="${o.dataset.modal}" min="0" step="500"></td>
            <td><input class="form-control-hz sm" name="item[${i}][catatan_pemeriksaan]" value="Sesuai nota"></td>
            <td><button type="button" class="hz-icon-action danger hapus"><i class="fa-solid fa-xmark"></i></button></td>`;
        body.appendChild(tr); sel.value = ''; total();
    });
    body.addEventListener('input', total);
    body.addEventListener('click', e => { if (e.target.closest('.hapus')) { e.target.closest('tr').remove(); total(); } });
})();
</script>
@endpush
