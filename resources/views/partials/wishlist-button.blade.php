@php
    $inWishlist = auth()->check() && in_array($perfume->id, auth()->user()->wishlistIds());
@endphp

@auth
    @if ($inWishlist)
        <form action="{{ route('wishlist.destroy', $perfume) }}" method="POST" class="d-inline">
            @csrf
            @method('DELETE')
            <button type="submit" class="btn btn-sm btn-wishlist active" title="Hapus dari wishlist">
                <i class="fa-solid fa-heart"></i> Favorit
            </button>
        </form>
    @else
        <form action="{{ route('wishlist.store', $perfume) }}" method="POST" class="d-inline">
            @csrf
            <button type="submit" class="btn btn-sm btn-wishlist" title="Tambah ke wishlist">
                <i class="fa-regular fa-heart"></i> Favorit
            </button>
        </form>
    @endif
@else
    <a href="{{ route('login') }}" class="btn btn-sm btn-wishlist" title="Login untuk menambahkan">
        <i class="fa-regular fa-heart"></i> Favorit
    </a>
@endauth