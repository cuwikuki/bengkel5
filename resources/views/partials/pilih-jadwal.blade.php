{{-- Komponen pilih montir + tanggal + slot jam (F-05: C1 & C2). Dipakai di booking & checkout. --}}
<div class="mb-3">
    <label class="small fw-bold text-uppercase mb-2 d-block">Tanggal pemasangan</label>
    <input type="date" name="tanggal" id="tanggal" class="input-el" style="max-width:240px"
           min="{{ now()->toDateString() }}" max="{{ now()->addDays(30)->toDateString() }}" value="{{ old('tanggal', ($tanggal ?? now()->addDay())->toDateString()) }}">
    <small class="text-muted-el d-block mt-1">Jam operasional {{ \App\Services\JadwalService::keteranganJam() }} WIB @if(pengaturan('hari_libur')) · Libur: {{ pengaturan('hari_libur') }} @endif</small>
</div>

<label class="small fw-bold text-uppercase mb-2 d-block">Pilih montir <span class="text-muted-el fw-normal text-lowercase">(beban antrean pada tanggal terpilih)</span></label>
<div class="row g-2 mb-3">
    <div class="col-md-4 col-6">
        <label class="d-block h-100 m-0">
            <input type="radio" name="montir_id" value="" class="d-none" @checked(! old('montir_id'))>
            <span class="montir-card">
                <span class="d-flex gap-2 align-items-center">
                    <span class="m-ava" style="background:var(--el-red)"><i class="fa-solid fa-shuffle"></i></span>
                    <span><b class="small text-uppercase d-block">Bebas</b><small class="text-muted-el">Pilihkan montir tersedia</small></span>
                </span>
            </span>
        </label>
    </div>
    @foreach($montir as $m)
        <div class="col-md-4 col-6">
            <label class="d-block h-100 m-0">
                <input type="radio" name="montir_id" value="{{ $m->id }}" class="d-none" @checked(old('montir_id') == $m->id)>
                <span class="montir-card">
                    <span class="d-flex gap-2 align-items-center mb-2">
                        <span class="m-ava">{{ collect(explode(' ', $m->nama))->map(fn($k)=>mb_substr($k,0,1))->take(2)->implode('') }}</span>
                        <span><b class="small text-uppercase d-block">{{ $m->nama }}</b><small class="text-muted-el">{{ $m->spesialisasi ?: 'Umum' }}</small></span>
                    </span>
                    <span class="d-flex justify-content-between small"><span>Antrean</span><b><span data-antrean="{{ $m->id }}">{{ $m->jumlah_antrean }}</span> kendaraan</b></span>
                    <span class="load-bar d-block mt-1"><span data-bar="{{ $m->id }}" style="width: {{ min(100, $m->jumlah_antrean * 20) }}%"></span></span>
                </span>
            </label>
        </div>
    @endforeach
</div>

<label class="small fw-bold text-uppercase mb-2 d-block">Pilih jam <span class="text-muted-el fw-normal text-lowercase" id="infoDurasi"></span></label>
<div id="slotGrid" class="slot-grid mb-1"><span class="text-muted-el small">Memuat slot…</span></div>
<small class="text-muted-el"><i class="fa-solid fa-circle-info"></i> Jam yang dicoret sudah penuh. Angka kecil = jumlah montir yang masih bebas.</small>

@push('scripts')
<script>
(function () {
    const form = document.getElementById('formJadwal');
    const grid = document.getElementById('slotGrid');
    const tanggal = document.getElementById('tanggal');
    const jamLama = @json(old('jam'));

    function durasi() {
        let d = parseInt(form.dataset.durasiDasar || 0);
        form.querySelectorAll('input[name="jasa[]"]:checked').forEach(c => d += parseInt(c.dataset.durasi || 0));
        return Math.max(30, d || 60);
    }
    function montir() {
        const m = form.querySelector('input[name="montir_id"]:checked');
        return m ? m.value : '';
    }
    async function muat() {
        if (!tanggal.value) return;
        document.getElementById('infoDurasi').textContent = '(durasi ± ' + durasi() + ' menit)';
        grid.innerHTML = '<span class="text-muted-el small">Memuat slot…</span>';
        const url = `{{ route('jadwal.slot') }}?tanggal=${tanggal.value}&durasi=${durasi()}&montir_id=${montir()}`;
        try {
            const res = await fetch(url, {headers: {'Accept': 'application/json'}});
            const data = await res.json();
            data.montir.forEach(m => {
                const a = document.querySelector(`[data-antrean="${m.id}"]`); if (a) a.textContent = m.antrean;
                const b = document.querySelector(`[data-bar="${m.id}"]`); if (b) b.style.width = Math.min(100, m.antrean * 20) + '%';
            });
            if (data.libur) { grid.innerHTML = '<span class="text-red small fw-bold">Bengkel libur pada tanggal ini. Silakan pilih tanggal lain.</span>'; return; }
            if (!data.slot.length) { grid.innerHTML = '<span class="text-muted-el small">Tidak ada slot tersedia.</span>'; return; }
            grid.innerHTML = data.slot.map(s => `
                <label><input type="radio" name="jam" value="${s.jam}" ${s.tersedia ? '' : 'disabled'} ${s.jam === jamLama && s.tersedia ? 'checked' : ''}>
                <span>${s.jam}<small>${s.tersedia ? s.montir_bebas + ' montir bebas' : 'penuh'}</small></span></label>`).join('');
            grid.querySelectorAll('input').forEach(i => i.addEventListener('change', () => form.dispatchEvent(new Event('ringkas'))));
        } catch (e) {
            grid.innerHTML = '<span class="text-red small">Gagal memuat slot. Muat ulang halaman.</span>';
        }
    }
    tanggal.addEventListener('change', muat);
    form.querySelectorAll('input[name="montir_id"]').forEach(i => i.addEventListener('change', muat));
    form.querySelectorAll('input[name="jasa[]"]').forEach(i => i.addEventListener('change', muat));
    window.muatSlot = muat;
    muat();
})();
</script>
@endpush
