@extends('layouts.app')

@section('title', 'Wishlist - ScentPedia')

@section('content')
<div class="container py-3">
    <h3 class="mb-4 fw-bold" style="color:#ffc107">Koleksi Favorit Saya</h3>

    @if ($perfumes->isEmpty())
        <div class="card p-5 text-center">
            <i class="fa-regular fa-heart fa-3x mb-3" style="color:#ffc107"></i>
            <p class="text-soft mb-4">Belum ada parfum di wishlist Anda.</p>
            <div>
                <a href="{{ route('catalog.index') }}" class="btn btn-warning fw-semibold">Jelajahi Katalog Parfum</a>
            </div>
        </div>
    @else
        <div class="row g-4">
            @foreach ($perfumes as $perfume)
                <div class="col-6 col-md-4 col-lg-3">
                    @include('partials.perfume-card', ['perfume' => $perfume])
                </div>
            @endforeach
        </div>
        <div class="mt-4">{{ $perfumes->links() }}</div>
    @endif
</div>
@endsection