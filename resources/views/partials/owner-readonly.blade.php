@if(auth()->user()->isOwner())
    <span class="owner-note"><i class="fa-solid fa-eye"></i> Mode Owner: hanya melihat. Perubahan data dilakukan oleh Admin.</span>
@endif
