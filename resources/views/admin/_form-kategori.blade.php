<div class="mb-3"><label class="form-label-hz">Nama</label><input name="nama" class="form-control-hz" value="{{ $k?->nama }}" required></div>
<div class="mb-3"><label class="form-label-hz">Deskripsi</label><textarea name="deskripsi" class="form-control-hz" rows="2">{{ $k?->deskripsi }}</textarea></div>
<div class="mb-2"><label class="form-label-hz">Ikon (Font Awesome)</label>
    <select name="ikon" class="form-select-hz">
        @foreach(['fa-solid fa-lightbulb' => 'Lampu', 'fa-solid fa-volume-high' => 'Audio', 'fa-solid fa-couch' => 'Interior', 'fa-solid fa-car-side' => 'Mobil', 'fa-solid fa-dharmachakra' => 'Velg', 'fa-solid fa-motorcycle' => 'Motor', 'fa-solid fa-shield-halved' => 'Keamanan', 'fa-solid fa-spray-can-sparkles' => 'Perawatan', 'fa-solid fa-gear' => 'Mesin/Part', 'fa-solid fa-box' => 'Umum'] as $v => $l)
            <option value="{{ $v }}" @selected(($k?->ikon ?? 'fa-solid fa-box') === $v)>{{ $l }}</option>
        @endforeach
    </select>
</div>
