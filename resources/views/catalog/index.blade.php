@extends('layouts.app')

@section('title', 'Katalog Parfum - ScentPedia')

@section('content')
<div class="container py-3">
    <div class="d-flex flex-wrap justify-content-between align-items-center mb-4">
        <h3 class="mb-0 fw-bold" style="color:#ffc107">Katalog Parfum</h3>
        <span class="text-soft small">Menampilkan {{ $perfumes->total() }} parfum</span>
    </div>

    <div class="row g-4">
        {{-- SIDEBAR FILTERISASI PRODUK --}}
        <div class="col-lg-3">
            <div class="card border-0 shadow-sm" style="background-color: #1a1d20; border-radius: 10px; overflow: hidden;">
                <div class="card-header bg-warning text-dark fw-bold py-3">
                    Filter & Urutkan
                </div>
                <div class="card-body text-light">
                    <form action="{{ route('catalog.index') }}" method="GET">
                        {{-- Pertahankan keyword pencarian (q) atau brand_id jika sedang aktif --}}
                        @if(request('q'))
                            <input type="hidden" name="q" value="{{ request('q') }}">
                        @endif
                        @if(request('brand_id'))
                            <input type="hidden" name="brand_id" value="{{ request('brand_id') }}">
                        @endif

                        {{-- 1. Sorting --}}
                        <div class="mb-4">
                            <label class="form-label fw-semibold text-warning small">Urutkan Berdasarkan</label>
                            <select name="sort" class="form-select bg-dark text-light border-secondary">
                                <option value="latest" {{ request('sort') == 'latest' ? 'selected' : '' }}>Terbaru</option>
                                <option value="rating_desc" {{ request('sort') == 'rating_desc' ? 'selected' : '' }}>Rating Tertinggi</option>
                                <option value="price_low" {{ request('sort') == 'price_low' ? 'selected' : '' }}>Harga Terendah</option>
                                <option value="price_high" {{ request('sort') == 'price_high' ? 'selected' : '' }}>Harga Tertinggi</option>
                            </select>
                        </div>

                        {{-- 2. Filter Rentang Anggaran (Budget) --}}
                        <div class="mb-4">
                            <label class="form-label fw-semibold text-warning small">Rentang Anggaran (Budget)</label>
                            <select name="budget" class="form-select bg-dark text-light border-secondary">
                                <option value="">Semua Budget</option>
                                <option value="under_300k" {{ request('budget') == 'under_300k' ? 'selected' : '' }}>&lt; Rp 300.000 (Ramah Kantong)</option>
                                <option value="300k_1m" {{ request('budget') == '300k_1m' ? 'selected' : '' }}>Rp 300.000 - Rp 1.000.000</option>
                                <option value="1m_2m" {{ request('budget') == '1m_2m' ? 'selected' : '' }}>Rp 1.000.000 - Rp 2.000.000</option>
                                <option value="above_2m" {{ request('budget') == 'above_2m' ? 'selected' : '' }}>&gt; Rp 2.000.000</option>
                            </select>
                        </div>

                        {{-- 3. Filter Tipe Brand (Checkbox) --}}
                        <div class="mb-4">
                            <label class="form-label fw-semibold text-warning small d-block">Tipe Brand</label>
                            @foreach($brandTypeOptions as $type)
                                <div class="form-check mb-2">
                                    <input class="form-check-input bg-dark border-secondary"
                                           type="checkbox"
                                           name="brand_types[]"
                                           value="{{ $type }}"
                                           id="brand_{{ Str::slug($type) }}"
                                           {{ in_array($type, request('brand_types', [])) ? 'checked' : '' }}>
                                    <label class="form-check-label text-light" for="brand_{{ Str::slug($type) }}">
                                        {{ $type }}
                                    </label>
                                </div>
                            @endforeach
                        </div>

                        {{-- 4. Filter Kategori Aroma (Notes) --}}
                        <div class="mb-4">
                            <label class="form-label fw-semibold text-warning small">Kategori Aroma (Notes)</label>
                            <select name="note" class="form-select bg-dark text-light border-secondary">
                                <option value="">-- Semua Aroma --</option>
                                @foreach($noteCategories as $key => $label)
                                    <option value="{{ $key }}" {{ request('note') == $key ? 'selected' : '' }}>
                                        {{ $label }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        {{-- Tombol Terapkan & Reset --}}
                        <div class="d-grid gap-2">
                            <button type="submit" class="btn btn-warning text-dark fw-bold">
                                Terapkan Filter
                            </button>
                            @if(request()->hasAny(['brand_types', 'note', 'budget', 'sort', 'q', 'brand_id', 'occasion']))
                                <a href="{{ route('catalog.index') }}" class="btn btn-outline-secondary btn-sm">
                                    Reset Filter
                                </a>
                            @endif
                        </div>
                    </form>
                </div>
            </div>
        </div>

        {{-- GRID KATALOG PARFUM --}}
        <div class="col-lg-9">
            @if ($perfumes->isEmpty())
                <div class="card p-5 text-center text-soft" style="background-color: #1a1d20; border-radius: 10px;">
                    <h5 class="text-warning fw-bold mb-2">Produk tidak ditemukan</h5>
                    <p class="mb-3">Kombinasi filter budget, tipe brand, atau aroma yang Anda pilih tidak cocok dengan data parfum di katalog.</p>
                    <div>
                        <a href="{{ route('catalog.index') }}" class="btn btn-warning text-dark fw-bold px-4">
                            Tampilkan Semua Parfum
                        </a>
                    </div>
                </div>
            @else
                <div class="row g-4">
                    @foreach ($perfumes as $perfume)
                        <div class="col-6 col-md-4">
                            @include('partials.perfume-card', ['perfume' => $perfume])
                        </div>
                    @endforeach
                </div>
                <div class="mt-4">{{ $perfumes->links() }}</div>
            @endif
        </div>
    </div>
</div>
@endsection