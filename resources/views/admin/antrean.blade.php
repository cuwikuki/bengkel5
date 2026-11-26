@extends('layouts.admin')
@section('title', 'Antrean Montir')
@section('content')
<div class="hz-card">
    <div class="hz-card-header mb-0">
        <div><h4 class="hz-card-title">Papan Antrean — {{ tgl($tanggal, 'l, d F Y') }}</h4><p class="hz-card-sub">{{ $booking->count() }} pekerjaan · {{ $booking->where('status', 'selesai')->count() }} selesai · {{ $booking->where('status', 'sedang_dikerjakan')->count() }} sedang dikerjakan</p></div>
        <form class="d-flex gap-2 align-items-center">
            <a href="{{ route('admin.antrean', ['tanggal' => $tanggal->copy()->subDay()->toDateString()]) }}" class="hz-icon-action"><i class="fa-solid fa-chevron-left"></i></a>
            <input type="date" name="tanggal" value="{{ $tanggal->toDateString() }}" class="form-control-hz sm" data-autosubmit>
            <a href="{{ route('admin.antrean', ['tanggal' => $tanggal->copy()->addDay()->toDateString()]) }}" class="hz-icon-action"><i class="fa-solid fa-chevron-right"></i></a>
            <a href="{{ route('admin.antrean') }}" class="btn-hz-light sm">Hari ini</a>
        </form>
    </div>
</div>
<div class="row g-3">
    @if($belumDitentukan->isNotEmpty())
        <div class="col-xxl col-xl-4 col-md-6">
            <div class="hz-queue" style="background:#FFF6E5">
                <div class="hz-queue-head"><span class="hz-avatar" style="background:var(--hz-orange)"><i class="fa-solid fa-question"></i></span><div><b>Belum ada montir</b><span class="d-block small text-hz-gray">{{ $belumDitentukan->count() }} perlu diatur</span></div></div>
                @foreach($belumDitentukan as $b) @include('admin._kartu-tugas', ['b' => $b]) @endforeach
            </div>
        </div>
    @endif
    @foreach($kolom as $k)
        <div class="col-xxl col-xl-4 col-md-6">
            <div class="hz-queue">
                <div class="hz-queue-head">
                    <span class="hz-avatar brand">{{ collect(explode(' ', $k['montir']->nama))->map(fn($x)=>mb_substr($x,0,1))->take(2)->implode('') }}</span>
                    <div><b>{{ $k['montir']->nama }}</b><span class="d-block small text-hz-gray">{{ $k['montir']->spesialisasi }} · {{ $k['tugas']->count() }} tugas</span></div>
                </div>
                @forelse($k['tugas'] as $b) @include('admin._kartu-tugas', ['b' => $b])
                @empty <div class="text-center text-hz-gray small py-4"><i class="fa-solid fa-mug-hot fa-2x mb-2 d-block" style="color:#d5dbef"></i>Tidak ada antrean</div>
                @endforelse
            </div>
        </div>
    @endforeach
</div>
@if($tanggal->isToday())
    @push('scripts')<script>setTimeout(() => location.reload(), 120000);</script>@endpush
@endif
@endsection
