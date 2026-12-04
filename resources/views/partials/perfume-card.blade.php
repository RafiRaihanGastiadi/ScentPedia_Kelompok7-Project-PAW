<div class="card h-100">
    @php
        $rawImg = $perfume->image ?? $perfume->gambar ?? null;
        $img = (is_string($rawImg) && trim($rawImg) !== '' && trim($rawImg) !== '-') ? trim($rawImg) : null;
        $placeholderImg = 'https://placehold.co/400x400/18181b/ffc107?text=Parfum';
        $imgSrc = $placeholderImg;

        if ($img) {
            $cleanPath = ltrim(str_replace('\\', '/', $img), '/');
            $basename = basename($cleanPath);
            $storageRelative = preg_replace('#^storage/#', '', $cleanPath);

            if (str_starts_with($cleanPath, 'http://') || str_starts_with($cleanPath, 'https://')) {
                $imgSrc = $cleanPath;
            } elseif (file_exists(public_path($cleanPath))) {
                $imgSrc = asset($cleanPath);
            } elseif (file_exists(public_path('storage/uploads/perfumes/' . $basename))) {
                $imgSrc = asset('storage/uploads/perfumes/' . $basename);
            } elseif (file_exists(public_path('uploads/perfumes/' . $basename))) {
                $imgSrc = asset('uploads/perfumes/' . $basename);
            } elseif (file_exists(storage_path('app/public/' . $storageRelative))) {
                $imgSrc = asset('storage/' . $storageRelative);
            }
        }

        $namaParfum = $perfume->name ?? '-';
        $namaBrand = $perfume->brand?->name ?? '-';

        $fullBottleVariants = $perfume->variants?->where('is_decant', false);
        $targetVariants = ($fullBottleVariants && $fullBottleVariants->isNotEmpty())
            ? $fullBottleVariants
            : $perfume->variants;

        $hargaMin = $targetVariants?->min('price_min') ?? 0;
        $hargaMax = $targetVariants?->max('price_max') ?? $hargaMin;

        // Otomatis pakai route detail yang terdaftar di web.php
        $detailUrl = \Illuminate\Support\Facades\Route::has('perfumes.show')
            ? route('perfumes.show', $perfume)
            : (\Illuminate\Support\Facades\Route::has('parfum.show') ? route('parfum.show', $perfume) : url('/parfum/' . $perfume->id));
    @endphp

    <a href="{{ $detailUrl }}" class="text-decoration-none">
        <img src="{{ $imgSrc }}"
             class="card-img-top" alt="{{ $namaParfum }}"
             onerror="this.onerror=null;this.src='{{ $placeholderImg }}';"
             style="aspect-ratio:1/1;object-fit:cover">
    </a>

    <div class="card-body d-flex flex-column">
        <small class="text-soft">{{ $namaBrand }}</small>
        <h6 class="mb-1">
            <a href="{{ $detailUrl }}" class="text-white text-decoration-none stretched-link">
                {{ $namaParfum }}
            </a>
        </h6>
        <div class="fw-semibold mb-3" style="color:#ffc107">
            @if($hargaMin > 0)
                @if($hargaMax > $hargaMin)
                    Rp {{ number_format($hargaMin, 0, ',', '.') }} – Rp {{ number_format($hargaMax, 0, ',', '.') }}
                @else
                    Rp {{ number_format($hargaMin, 0, ',', '.') }}
                @endif
            @else
                {{ ($perfume->price_range && $perfume->price_range !== '-') ? $perfume->price_range : 'Harga belum tersedia' }}
            @endif
        </div>
        <div class="mt-auto text-end position-relative" style="z-index: 2;">
            @include('partials.wishlist-button', ['perfume' => $perfume])
        </div>
    </div>
</div>