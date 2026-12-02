@extends('layouts.app')

@section('title', 'Admin - Kelola Data Parfum')

@section('content')
<div class="container py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="fw-bold text-warning">Kelola Data Parfum</h2>
        <a href="{{ route('admin.perfumes.create') }}" class="btn btn-warning fw-bold">+ Tambah Parfum Baru</a>
    </div>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <div class="card shadow-sm">
        <div class="card-body p-0">
            <table class="table table-dark table-hover mb-0 align-middle">
                <thead>
                    <tr>
                        <th>Gambar</th>
                        <th>Nama Parfum</th>
                        <th>Brand</th>
                        <th>Estimasi Harga</th>
                        <th>Situasi</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($perfumes as $perfume)
                        @php
                            // Mengambil path gambar dari image_path atau image
                            $imagePath = $perfume->image_path ?? $perfume->image;
                        @endphp
                        <tr>
                            <td>
                                @if($imagePath)
                                    <img src="{{ asset('storage/' . ltrim($imagePath, '/')) }}" alt="{{ $perfume->name }}" style="width: 50px; height: 50px; object-fit: cover;" class="rounded">
                                @else
                                    <span class="badge bg-secondary">No Image</span>
                                @endif
                            </td>
                            <td class="fw-bold">{{ $perfume->name }}</td>
                            <td>{{ $perfume->brand->name ?? '-' }}</td>
                            <td>{{ $perfume->price_range }}</td>
                            <td><span class="badge bg-warning text-dark">{{ $perfume->situation ?? $perfume->occasion }}</span></td>
                            <td>
                                <a href="{{ route('admin.perfumes.edit', $perfume->id) }}" class="btn btn-sm btn-warning me-1">Edit</a>
                                <form action="{{ route('admin.perfumes.destroy', $perfume->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Yakin ingin menghapus parfum ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-danger">Hapus</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center py-4 text-muted">Belum ada data parfum. Klik tombol tambah untuk menginput data.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection