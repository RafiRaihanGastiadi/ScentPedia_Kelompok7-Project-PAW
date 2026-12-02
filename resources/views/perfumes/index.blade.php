@extends('layouts.app')

@section('content')
<div style="background-color: #111827; min-height: 100vh; color: #f3f4f6; padding: 32px 16px;">
    <div style="max-width: 1200px; margin: 0 auto;">
        
        <!-- Form Utama (Membungkus Header & Sidebar agar parameter filter & sort menyatu) -->
        <form action="{{ route('catalog.index') }}" method="GET" id="filterForm">
            
            <!-- Header -->
            <div style="margin-bottom: 24px; border-bottom: 1px solid #374151; padding-bottom: 16px; display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 16px;">
                <div>
                    <h1 style="font-size: 28px; font-weight: 800; color: #eab308; margin: 0;">Katalog Parfum</h1>
                    <p style="font-size: 14px; color: #9ca3af; margin-top: 4px;">Jelajahi koleksi wewangian terbaik di ScentPedia</p>
                </div>
                
                <!-- Dropdown Urutkan dengan Onchange Submit -->
                <div>
                    <label style="font-size: 13px; color: #9ca3af; margin-right: 8px;">Urutkan:</label>
                    <select name="sort" onchange="this.form.submit()" style="background-color: #1f2937; border: 1px solid #374151; color: #d1d5db; padding: 6px 12px; border-radius: 6px; font-size: 14px; cursor: pointer;">
                        <option value="latest" {{ request('sort', 'latest') == 'latest' ? 'selected' : '' }}>Terbaru</option>
                        <option value="price_low" {{ request('sort') == 'price_low' ? 'selected' : '' }}>Harga Terendah</option>
                        <option value="price_high" {{ request('sort') == 'price_high' ? 'selected' : '' }}>Harga Tertinggi</option>
                    </select>
                </div>
            </div>

            <!-- Container 2 Kolom: Filter Sidebar & Content Grid -->
            <div style="display: flex; gap: 24px; flex-wrap: wrap;">
                
                <!-- Sidebar Filter -->
                <div style="flex: 1; min-width: 240px; max-width: 280px; background-color: #1f2937; padding: 20px; border-radius: 12px; border: 1px solid #374151; height: fit-content;">
                    <h2 style="font-size: 16px; font-weight: 700; color: #facc15; border-bottom: 1px solid #374151; padding-bottom: 8px; margin-top: 0;">Filter Parfum</h2>
                    
                    <!-- Dropdown Brand Dinamis -->
                    <div style="margin-top: 16px;">
                        <label style="display: block; font-size: 13px; font-weight: 600; color: #d1d5db; margin-bottom: 6px;">Brand</label>
                        <select name="brand_id" style="width: 100%; background-color: #111827; border: 1px solid #374151; color: #d1d5db; padding: 8px; border-radius: 6px; font-size: 13px;">
                            <option value="">Semua Brand</option>
                            @foreach($brands as $brand)
                                <option value="{{ $brand->id }}" {{ request('brand_id') == $brand->id ? 'selected' : '' }}>
                                    {{ $brand->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <!-- Checkbox Occasion -->
                    <div style="margin-top: 16px;">
                        <label style="display: block; font-size: 13px; font-weight: 600; color: #d1d5db; margin-bottom: 6px;">Occasion</label>
                        <div style="font-size: 13px; color: #9ca3af; display: flex; flex-direction: column; gap: 6px;">
                            <label>
                                <input type="checkbox" name="occasion[]" value="Daily Wear" {{ is_array(request('occasion')) && in_array('Daily Wear', request('occasion')) ? 'checked' : '' }}> Daily Wear
                            </label>
                            <label>
                                <input type="checkbox" name="occasion[]" value="Date Night" {{ is_array(request('occasion')) && in_array('Date Night', request('occasion')) ? 'checked' : '' }}> Date Night
                            </label>
                            <label>
                                <input type="checkbox" name="occasion[]" value="Formal / Office" {{ is_array(request('occasion')) && in_array('Formal / Office', request('occasion')) ? 'checked' : '' }}> Formal / Office
                            </label>
                        </div>
                    </div>

                    <button type="submit" style="width: 100%; margin-top: 20px; background-color: #eab308; color: #030712; font-weight: 700; padding: 8px; border: none; border-radius: 6px; cursor: pointer;">
                        Terapkan Filter
                    </button>

                    @if(request()->hasAny(['brand_id', 'occasion', 'sort']))
                        <a href="{{ route('catalog.index') }}" style="display: block; text-align: center; margin-top: 10px; font-size: 12px; color: #9ca3af; text-decoration: underline;">
                            Reset Filter
                        </a>
                    @endif
                </div>

                <!-- Area Grid Produk -->
                <div style="flex: 3; min-width: 300px;">
                    <!-- Alert Notifikasi Jika Berhasil Tambah Wishlist -->
                    @if(session('success'))
                        <div style="background-color: #065f46; color: #34d399; padding: 12px 16px; border-radius: 8px; margin-bottom: 20px; font-size: 14px;">
                            {{ session('success') }}
                        </div>
                    @endif

                    <div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(220px, 1fr)); gap: 20px;">
                        @forelse ($perfumes as $perfume)
                            <div style="background-color: #1f2937; border-radius: 12px; border: 1px solid #374151; overflow: hidden; display: flex; flex-direction: column; justify-content: space-between;">
                                
                                <div>
                                    <!-- Frame Gambar Proporsional -->
                                    <div style="width: 100%; height: 180px; background-color: #030712; display: flex; align-items: center; justify-content: center; overflow: hidden; position: relative;">
                                        @if($perfume->image && file_exists(public_path($perfume->image)))
                                            <img src="{{ asset($perfume->image) }}" alt="{{ $perfume->name }}" style="width: 100%; height: 100%; object-fit: contain; padding: 8px;">
                                        @else
                                            <div style="text-align: center; color: #4b5563;">
                                                <span style="font-size: 12px; font-weight: 600; text-transform: uppercase;">No Image</span>
                                            </div>
                                        @endif
                                    </div>

                                    <!-- Detail Parfum -->
                                    <div style="padding: 14px;">
                                        <span style="font-size: 11px; font-weight: 700; color: #facc15; text-transform: uppercase;">
                                            {{ $perfume->brand->name ?? 'ScentPedia' }}
                                        </span>
                                        
                                        <h3 style="font-size: 15px; font-weight: 700; color: #f3f4f6; margin: 4px 0 6px 0; line-height: 1.3;">
                                            {{ $perfume->name }}
                                        </h3>

                                        <p style="font-size: 12px; color: #9ca3af; margin: 0 0 10px 0;">
                                            Occasion: {{ $perfume->occasion }}
                                        </p>

                                        <div style="border-top: 1px solid #374151; padding-top: 8px;">
                                            <span style="font-size: 11px; color: #9ca3af; display: block;">Kisaran Harga</span>
                                            <span style="font-size: 13px; font-weight: 800; color: #facc15;">{{ $perfume->price_range }}</span>
                                        </div>
                                    </div>
                                </div>

                                <!-- Tombol Aksi (Lihat Detail & Wishlist) -->
                                <div style="padding: 14px; padding-top: 0; display: flex; gap: 8px; align-items: center;">
                                    <!-- Tombol Detail -->
                                    <a href="{{ route('perfumes.show', $perfume->id) }}" style="flex: 1; text-align: center; background-color: #374151; color: #f3f4f6; font-size: 12px; font-weight: 600; padding: 8px; border-radius: 6px; text-decoration: none;">
                                        Lihat Detail
                                    </a>

                                    <!-- Form / Tombol Wishlist -->
                                    <button type="submit" form="wishlist-form-{{ $perfume->id }}" style="background-color: #111827; border: 1px solid #eab308; color: #eab308; font-size: 14px; padding: 6px 10px; border-radius: 6px; cursor: pointer; display: flex; align-items: center; justify-content: center;" title="Tambah ke Wishlist">
                                        ❤️
                                    </button>
                                </div>

                            </div>
                        @empty
                            <div style="grid-column: 1 / -1; background-color: #1f2937; padding: 24px; border-radius: 12px; text-align: center; color: #9ca3af;">
                                Belum ada data parfum yang sesuai dengan kriteria.
                            </div>
                        @endforelse
                    </div>

                    <!-- Navigasi Pagination -->
                    <div style="margin-top: 32px; display: flex; justify-content: center;">
                        {{ $perfumes->links() }}
                    </div>
                </div>

            </div>
        </form>

        @auth
            @foreach ($perfumes as $perfume)
                <form id="wishlist-form-{{ $perfume->id }}" action="{{ route('wishlist.store', $perfume->id) }}" method="POST" style="display: none;">
                    @csrf
                </form>
            @endforeach
        @else
            @foreach ($perfumes as $perfume)
                <form id="wishlist-form-{{ $perfume->id }}" action="{{ route('login') }}" method="GET" style="display: none;">
                </form>
            @endforeach
        @endauth

    </div>
</div>
@endsectiona