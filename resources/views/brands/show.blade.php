@extends('layouts.app')

@section('content')
<div class="container py-4">
    <!-- Tombol Kembali -->
    <a href="{{ route('brands.index') }}" class="btn btn-outline-secondary btn-sm mb-4">
        <i class="fas fa-arrow-left me-1"></i> Kembali ke Daftar Brand
    </a>

    <!-- Detail Profil Brand -->
    <div class="card bg-dark text-light border-secondary shadow-lg mb-5 overflow-hidden">
        <div class="card-body p-4 p-md-5">
            <div class="d-flex flex-column flex-md-row align-items-center gap-4 mb-4 pb-4 border-bottom border-secondary">
                <!-- Foto Logo / Inisial Brand -->
                <div class="text-center">
                    @if($brand->logo_path)
                        @php
                            $cleanLogo = ltrim(str_replace('\\', '/', $brand->logo_path), '/');
                            $logoRelative = preg_replace('#^storage/#', '', $cleanLogo);
                            $logoSrc = (Str::startsWith($cleanLogo, ['http://', 'https://', 'data:']))
                                ? $cleanLogo
                                : asset('storage/' . $logoRelative);
                        @endphp
                        <img src="{{ $logoSrc }}" alt="{{ $brand->name }}" class="rounded bg-white p-2 object-fit-contain shadow-sm" style="width: 120px; height: 120px;" onerror="this.onerror=null; this.src='https://placehold.co/120x120/ffc107/1e1e1e?text={{ strtoupper(substr($brand->name, 0, 2)) }}';">
                    @else
                        <div class="rounded bg-warning text-dark d-flex align-items-center justify-content-center fw-bold fs-1 shadow-sm" style="width: 120px; height: 120px;">
                            {{ strtoupper(substr($brand->name, 0, 2)) }}
                        </div>
                    @endif
                </div>

                <!-- Informasi Identitas Brand -->
                <div class="flex-grow-1 text-center text-md-start">
                    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center mb-2">
                        <h1 class="fw-bold text-warning mb-1 display-6">{{ $brand->name }}</h1>
                        <span class="badge bg-warning text-dark px-3 py-2 fw-bold fs-6 mt-2 mt-md-0 align-self-md-start">
                            {{ $brand->brand_character ?? 'Signature Collection' }}
                        </span>
                    </div>
                    <p class="text-muted mb-0">
                        <i class="fas fa-globe me-1"></i> {{ $brand->country }}  |  
                        <i class="fas fa-history me-1"></i> Berdiri Tahun {{ $brand->established_year ?? '-' }}
                    </p>
                </div>
            </div>

            <!-- Keunikan & Filosofi -->
            <div>
                <h5 class="text-warning fw-bold mb-2">
                    <i class="fas fa-gem me-1"></i> Filosofi & Keunikan Brand
                </h5>
                <p class="lh-lg text-light opacity-90 mb-0">
                    {{ $brand->uniqueness_description ?? $brand->short_description }}
                </p>
            </div>
        </div>
    </div>

    <!-- Koleksi Parfum Milik Brand Ini -->
    <h3 class="fw-bold text-warning mb-4">
        <i class="fas fa-spray-can me-2"></i>Koleksi Parfum {{ $brand->name }}
    </h3>
    
    <div class="row g-4">
        @forelse($brand->perfumes as $perfume)
            @php
                $rawImg = $perfume->image ?? $perfume->image_url ?? $perfume->gambar ?? null;
                $img = (is_string($rawImg) && trim($rawImg) !== '' && trim($rawImg) !== '-') ? trim($rawImg) : null;
                $imgSrc = null;

                if ($img) {
                    $cleanPath = ltrim(str_replace('\\', '/', $img), '/');
                    $basename = basename($cleanPath);
                    $storageRelative = preg_replace('#^storage/#', '', $cleanPath);

                    if (str_starts_with($cleanPath, 'http://') || str_starts_with($cleanPath, 'https://') || str_starts_with($cleanPath, 'data:')) {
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
            <div class="col-6 col-md-4 col-lg-3">
                <div class="card h-100 bg-dark text-light border-secondary shadow-sm overflow-hidden">
                    <div class="bg-secondary bg-opacity-25 text-center d-flex align-items-center justify-content-center p-2" style="height: 200px;">
                        @if($imgSrc)
                            <img src="{{ $imgSrc }}" class="card-img-top object-fit-contain w-100 h-100" alt="{{ $perfume->name }}" onerror="this.onerror=null; this.src='https://placehold.co/300x300/1e1e1e/ffc107?text=ScentPedia';">
                        @else
                            <div class="d-flex flex-column align-items-center justify-content-center text-muted py-4">
                                <i class="fas fa-spray-can fa-3x mb-2 text-warning opacity-75"></i>
                                <span class="small opacity-75">No Image</span>
                            </div>
                        @endif
                    </div>

                    <div class="card-body d-flex flex-column p-3">
                        <h6 class="card-title fw-bold text-warning text-truncate mb-1" title="{{ $perfume->name }}">
                            {{ $perfume->name }}
                        </h6>
                        <p class="text-muted small mb-3">
                            {{ $perfume->concentration ?? 'Eau De Parfum' }}
                        </p>
                        
                        <div class="mt-auto">
                            <a href="{{ route('perfumes.show', $perfume->id_parfum ?? $perfume->id) }}" class="btn btn-outline-warning btn-sm w-100 fw-semibold">
                                Detail Parfum
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-12 text-center py-5">
                <p class="text-muted fs-5">Belum ada koleksi parfum yang terdaftar untuk brand ini.</p>
            </div>
        @endforelse
    </div>
</div>
@endsection