@if(session('sukses'))
    <div class="alert alert-success alert-el alert-dismissible fade show mt-3" role="alert">
        <i class="fa-solid fa-circle-check me-1"></i> {!! session('sukses') !!}
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
    </div>
@endif
@if(session('error'))
    <div class="alert alert-danger alert-el alert-dismissible fade show mt-3" role="alert">
        <i class="fa-solid fa-triangle-exclamation me-1"></i> {{ session('error') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
    </div>
@endif
@if($errors->any())
    <div class="alert alert-danger alert-el mt-3" role="alert">
        <i class="fa-solid fa-triangle-exclamation me-1"></i> <strong>Periksa kembali isian Anda:</strong>
        <ul class="mb-0 mt-1">
            @foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach
        </ul>
    </div>
@endif
