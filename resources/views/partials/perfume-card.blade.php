<div class="card h-100">
    <a href="{{ route('perfumes.show', $perfume->id) }}" class="text-decoration-none">
        <img src="{{ $perfume->image ? asset('storage/'.$perfume->image) : 'https://placehold.co/400x400/18181b/ffc107?text=Parfum' }}"
             class="card-img-top" alt="{{ $perfume->name }}"
             style="aspect-ratio:1/1;object-fit:cover">
    </a>
    <div class="card-body d-flex flex-column">
        <small class="text-soft">{{ $perfume->brand?->name ?? '-' }}</small>
        <h6 class="mb-1">
            <a href="{{ route('perfumes.show', $perfume->id) }}" class="text-decoration-none text-reset">{{ $perfume->name }}</a>
        </h6>
        <div class="fw-semibold mb-3" style="color:#ffc107">
            {{ $perfume->price_range ?: 'Harga belum tersedia' }}
        </div>
        <div class="mt-auto text-end">
            @include('partials.wishlist-button', ['perfume' => $perfume])
        </div>
    </div>
</div>