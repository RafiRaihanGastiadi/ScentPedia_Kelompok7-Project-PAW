@extends('layouts.app')

@section('content')
<div class="container py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="fw-bold text-warning mb-0">Edit Brand: {{ $brand->name }}</h2>
        <a href="{{ route('admin.brands.index') }}" class="btn btn-outline-light btn-sm">← Kembali</a>
    </div>

    @if($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="card bg-dark text-light border-secondary shadow-sm">
        <div class="card-body">
            <form action="{{ route('admin.brands.update', $brand->id) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')

                <div class="mb-3">
                    <label class="form-label">Nama Brand <span class="text-danger">*</span></label>
                    <input type="text" name="name" value="{{ old('name', $brand->name) }}" class="form-control bg-secondary text-light border-0" required>
                </div>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Negara Asal <span class="text-danger">*</span></label>
                        <input type="text" name="country" value="{{ old('country', $brand->country) }}" class="form-control bg-secondary text-light border-0" required>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Tahun Berdiri</label>
                        <input type="number" name="established_year" value="{{ old('established_year', $brand->established_year) }}" class="form-control bg-secondary text-light border-0">
                    </div>
                </div>

                <div class="mb-3">
                    <label class="form-label">Karakter Brand</label>
                    <input type="text" name="brand_character" value="{{ old('brand_character', $brand->brand_character) }}" class="form-control bg-secondary text-light border-0">
                </div>

                <div class="mb-3">
                    <label class="form-label">Deskripsi Singkat</label>
                    <textarea name="short_description" rows="2" class="form-control bg-secondary text-light border-0">{{ old('short_description', $brand->short_description) }}</textarea>
                </div>

                <div class="mb-3">
                    <label class="form-label">Filosofi & Keunikan Brand</label>
                    <textarea name="uniqueness_description" rows="4" class="form-control bg-secondary text-light border-0">{{ old('uniqueness_description', $brand->uniqueness_description) }}</textarea>
                </div>

                @if($brand->logo_path)
                    @php
                        $currentLogo = Str::startsWith($brand->logo_path, ['http://', 'https://'])
                            ? $brand->logo_path
                            : asset('storage/' . $brand->logo_path);
                    @endphp
                    <div class="mb-3">
                        <label class="form-label d-block">Logo Saat Ini</label>
                        <img src="{{ $currentLogo }}" alt="{{ $brand->name }}" class="rounded bg-white p-1 object-fit-contain" style="width: 72px; height: 72px;" onerror="this.style.display='none';">
                    </div>
                @endif

                <div class="mb-3">
                    <label class="form-label">Ganti Logo (Upload File Baru)</label>
                    <input type="file" name="logo" class="form-control bg-secondary text-light border-0" accept=".jpg,.jpeg,.jpe,.png,.webp,.svg,image/*">
                </div>

                <div class="mb-4">
                    <label class="form-label">Atau Update URL Logo (Opsional)</label>
                    <input type="text" name="logo_url" value="{{ old('logo_url', Str::startsWith($brand->logo_path ?? '', ['http://', 'https://']) ? $brand->logo_path : '') }}" class="form-control bg-secondary text-light border-0">
                </div>

                <button type="submit" class="btn btn-warning text-dark fw-semibold">Update Brand</button>
            </form>
        </div>
    </div>
</div>
@endsection