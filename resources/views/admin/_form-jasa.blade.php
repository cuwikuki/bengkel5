<div class="mb-2"><label class="form-label-hz">Kategori</label>
    <select name="kategori_jasa_id" class="form-select-hz">@foreach($kategoriJasa as $kj)<option value="{{ $kj->id }}" @selected($j?->kategori_jasa_id == $kj->id)>{{ $kj->nama }}</option>@endforeach</select></div>
<div class="mb-2"><label class="form-label-hz">Nama jasa</label><input name="nama" class="form-control-hz" value="{{ $j?->nama }}" required></div>
<div class="mb-2"><label class="form-label-hz">Deskripsi</label><textarea name="deskripsi" class="form-control-hz" rows="2">{{ $j?->deskripsi }}</textarea></div>
<div class="row g-2 mb-2">
    <div class="col"><label class="form-label-hz">Harga</label><input type="number" name="harga" class="form-control-hz" value="{{ $j?->harga ? (int) $j->harga : '' }}" min="0" step="5000" placeholder="kosong = konfirmasi"></div>
    <div class="col"><label class="form-label-hz">Durasi (menit)</label><input type="number" name="durasi_menit" class="form-control-hz" value="{{ $j?->durasi_menit ?? 60 }}" min="15" step="15" required></div>
</div>
<div class="form-check form-switch"><input class="form-check-input" type="checkbox" name="perlu_konfirmasi_harga" value="1" @checked($j?->perlu_konfirmasi_harga)><label class="form-check-label fw-bold">Harga perlu dikonfirmasi admin</label></div>
<div class="form-check form-switch"><input class="form-check-input" type="checkbox" name="tersedia" value="1" @checked($j?->tersedia ?? true)><label class="form-check-label fw-bold">Tersedia untuk booking</label></div>
