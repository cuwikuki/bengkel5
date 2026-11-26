<div class="mb-2"><label class="form-label-hz">Nama</label><input name="nama" class="form-control-hz" value="{{ $m?->nama }}" required></div>
<div class="mb-2"><label class="form-label-hz">Telepon</label><input name="telepon" class="form-control-hz" value="{{ $m?->telepon }}"></div>
<div class="mb-2"><label class="form-label-hz">Spesialisasi</label><input name="spesialisasi" class="form-control-hz" value="{{ $m?->spesialisasi }}" placeholder="mis. Kelistrikan & Lampu"></div>
<div class="form-check form-switch"><input class="form-check-input" type="checkbox" name="aktif" value="1" @checked($m?->aktif ?? true)><label class="form-check-label fw-bold">Aktif menerima booking</label></div>
