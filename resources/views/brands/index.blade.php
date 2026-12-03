@extends('layouts.app')

@section('content')
<div class="container py-4">
    <!-- Header Halaman -->
    <div class="text-center mb-5">
        <h1 class="fw-bold text-warning display-5">Eksplorasi Brand Parfum</h1>
        <p class="text-secondary lead">Kenali profil, filosofi, dan keunikan wewangian ikonis dari berbagai rumah parfum ternama dunia dan lokal.</p>
    </div>

    <!-- Grid Brand -->
    <div class="row g-4">
        @forelse($brands as $brand)
            <div class="col-md-6 col-lg-4">
                <div class="card h-100 bg-dark text-light border-secondary shadow-sm hover-shadow transition">
                    <div class="card-body d-flex flex-column">
                        <div class="d-flex align-items-center justify-content-between mb-3">
                            <h4 class="card-title fw-bold text-warning mb-0">{{ $brand->name }}</h4>
                            <span class="badge bg-outline-warning border border-warning text-warning small">{{ $brand->country }}</span>
                        </div>
                        
                        <p class="text-muted small mb-2">
                            <i class="fas fa-calendar-alt me-1"></i> Berdiri: <strong>{{ $brand->established_year ?? '-' }}</strong>
                        </p>
                        
                        <p class="card-text text-light opacity-75 small flex-grow-1">
                            {{ $brand->short_description }}
                        </p>

                        <div class="mt-3 pt-3 border-top border-secondary d-flex align-items-center justify-content-between">
                            <span class="badge bg-secondary text-light">
                                {{ $brand->perfumes_count ?? 0 }} Koleksi Parfum
                            </span>
                            <a href="{{ route('brands.show', $brand->slug) }}" class="btn btn-warning btn-sm fw-semibold">
                                Lihat Profil <i class="fas fa-arrow-right ms-1"></i>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-12 text-center py-5">
                <p class="text-muted fs-5">Belum ada data brand yang tersedia.</p>
            </div>
        @endforelse
    </div>
</div>
@endsection