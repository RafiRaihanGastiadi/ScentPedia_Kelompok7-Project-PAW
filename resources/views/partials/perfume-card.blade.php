<div class="card h-100">
    <img src="{{ $perfume->gambar ? asset('storage/'.$perfume->gambar) : 'https://placehold.co/400x400/18181b/ffc107?text=Parfum' }}"
         class="card-img-top" alt="{{ $perfume->nama }}"
         style="aspect-ratio:1/1;object-fit:cover">
    <div class="card-body d-flex flex-column">
        <small class="text-soft">{{ $perfume->brand?->nama ?? '-' }}</small>
        <h6 class="mb-1">{{ $perfume->nama }}</h6>
        <div class="fw-semibold mb-3" style="color:#ffc107">
            Rp {{ number_format($perfume->harga, 0, ',', '.') }}
        </div>
        <div class="mt-auto text-end">
            @include('partials.wishlist-button', ['perfume' => $perfume])
        </div>
    </div>
</div>