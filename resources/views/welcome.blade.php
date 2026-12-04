@extends('layouts.app')

@section('title', 'ScentPedia - Beranda')

@section('content')
<div class="container py-4">

    <!-- 1. HERO BANNER (DENGAN BACKGROUND GAMBAR) -->
    <div class="position-relative p-5 mb-5 rounded-3 border border-secondary shadow-lg overflow-hidden" 
         style="background: linear-gradient(90deg, rgba(15,23,42,0.95) 35%, rgba(15,23,42,0.4) 100%), url('{{ asset('storage/uploads/banner-scent.jpe') }}') center right / cover no-repeat;">
        
        <!-- Konten Teks Banner -->
        <div class="container-fluid py-3 max-w-2xl position-relative" style="z-index: 1;">
            <span class="badge bg-warning text-dark uppercase mb-2">Pusat Referensi Parfum</span>
            <h1 class="display-5 fw-bold text-warning mb-3">Selamat Datang di ScentPedia</h1>
            <p class="fs-6 text-light mb-4">Temukan aroma khas impianmu, eksplorasi ribuan wewangian terbaik dunia, dan baca ulasan lengkapnya di platform katalog digital kami.</p>
            <div class="d-flex gap-2">
                <a href="/katalog" class="btn btn-warning font-weight-bold px-4 py-2">Lihat Katalog</a>
                <a href="#berita" class="btn btn-outline-light px-4 py-2">Baca Tips Parfum</a>
            </div>
        </div>
    </div>

    <!-- 2. BRAND QUICK ACCESS -->
    <div class="mb-5">
        <h4 class="fw-bold text-white mb-3 border-start border-4 border-warning ps-3">Jelajahi Brand Populer</h4>
        <div class="row row-cols-2 row-cols-sm-3 row-cols-md-6 g-2">
            @foreach(['Yves Saint Laurent', 'Christian Dior', 'Byredo', 'Xerjoff', 'Project 1945', 'Mykonos'] as $brandName)
                <div class="col">
                    <a href="/katalog?q={{ urlencode($brandName) }}" class="btn btn-outline-secondary w-100 text-truncate text-light py-2 text-decoration-none">
                        <small class="fw-semibold">{{ $brandName }}</small>
                    </a>
                </div>
            @endforeach
        </div>
    </div>

    <!-- 3. FEATURED PERFUMES -->
    <div class="mb-5">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h4 class="fw-bold text-white border-start border-4 border-warning ps-3 m-0">Rekomendasi Terbaik</h4>
            <a href="/katalog" class="text-warning text-decoration-none small font-weight-bold">Lihat Semua →</a>
        </div>
        <div class="row row-cols-1 row-cols-sm-2 row-cols-md-4 g-4">
            @foreach($featuredPerfumes ?? [] as $perfume)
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
                @endphp
                <div class="col">
                    <div class="card h-100 bg-dark border-secondary text-white shadow-sm">
                        <img src="{{ $imgSrc }}"
                             class="card-img-top p-3"
                             alt="{{ $perfume->name }}"
                             onerror="this.onerror=null;this.src='{{ $placeholderImg }}';"
                             style="height: 180px; object-fit: contain;">
                        <div class="card-body d-flex flex-column justify-content-between">
                            <div>
                                <small class="text-warning uppercase fw-bold d-block mb-1">{{ $perfume->brand->name ?? '-' }}</small>
                                <h6 class="card-title fw-bold text-truncate mb-1">{{ $perfume->name }}</h6>
                                <p class="card-text text-muted small mb-3">{{ $perfume->price_range }}</p>
                            </div>
                            <a href="/parfum/{{ $perfume->id }}" class="btn btn-sm btn-outline-light w-100">Lihat Detail</a>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>

    <!-- 4. BANNER BERITA & TIPS -->
    <div id="berita" class="mb-4">
        <h4 class="fw-bold text-white mb-3 border-start border-4 border-warning ps-3">Edukasi & Tips Parfum</h4>
        <div class="row g-4">
            <div class="col-md-6">
                <div class="card bg-dark border-secondary text-white h-100 p-3">
                    <div class="card-body">
                        <span class="badge bg-warning text-dark mb-2">PANDUAN</span>
                        <h5 class="card-title fw-bold text-white">Memahami Konsentrasi: EDP vs EDT vs Extrait</h5>
                        <p class="card-text text-secondary small">Tahukah kamu bahwa ketahanan parfum ditentukan oleh persentase minyak wangi di dalamnya? Extrait de Parfum memiliki konsentrasi tertinggi hingga 40%.</p>
                    </div>
                    <div class="card-footer bg-transparent border-0 text-muted small">ScentPedia Journal • 3 min read</div>
                </div>
            </div>

            <div class="col-md-6">
                <div class="card bg-dark border-secondary text-white h-100 p-3">
                    <div class="card-body">
                        <span class="badge bg-warning text-dark mb-2">TIPS & TRIK</span>
                        <h5 class="card-title fw-bold text-white">Cara Menyimpan Parfum Agar Aromanya Awet</h5>
                        <p class="card-text text-secondary small">Hindari menyimpan parfum di kamar mandi atau area terkena sinar matahari langsung. Suhu ruangan yang stabil menjaga molekul aroma tidak rusak.</p>
                    </div>
                    <div class="card-footer bg-transparent border-0 text-muted small">ScentPedia Journal • 2 min read</div>
                </div>
            </div>
        </div>
    </div>

</div>
@endsection