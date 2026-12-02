@extends('layouts.app')

@section('title', 'Admin - Edit Parfum')

@section('content')
<div class="container py-4">
    <div class="card bg-dark text-white border-secondary shadow-sm">
        <div class="card-header border-secondary">
            <h4 class="text-warning mb-0">Edit Data Parfum</h4>
        </div>
        <div class="card-body">
            <form action="{{ route('admin.perfumes.update', $perfume->id) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')

                <div class="mb-3">
                    <label class="form-label">Nama Parfum</label>
                    <input type="text" name="name" class="form-control bg-secondary text-white border-0" value="{{ $perfume->name }}" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Brand</label>
                    <select name="brand_id" class="form-select bg-secondary text-white border-0" required>
                        @foreach($brands as $brand)
                            <option value="{{ $brand->id }}" {{ $perfume->brand_id == $brand->id ? 'selected' : '' }}>
                                {{ $brand->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="mb-3">
                    <label class="form-label">Estimasi Harga</label>
                    <input type="text" name="price_range" class="form-control bg-secondary text-white border-0" value="{{ $perfume->price_range }}" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Situasi / Penggunaan</label>
                    <input type="text" name="occasion" class="form-control bg-secondary text-white border-0" value="{{ $perfume->occasion ?? $perfume->situation }}">
                </div>

                <div class="mb-3">
                    <label class="form-label">Ganti Gambar (Opsional)</label>
                    <input type="file" name="image" class="form-control bg-secondary text-white border-0">
                    <small class="text-muted">Biarkan kosong jika tidak ingin memperbarui gambar.</small>
                </div>

                <button type="submit" class="btn btn-warning fw-bold">Simpan Perubahan</button>
                <a href="{{ route('admin.perfumes.index') }}" class="btn btn-outline-light">Batal</a>
            </form>
        </div>
    </div>
</div>
@endsection