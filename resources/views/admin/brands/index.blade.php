@extends('layouts.app')

@section('content')
<div class="container py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="fw-bold text-warning mb-0">Kelola Data Brand</h2>
        <a href="{{ route('admin.brands.create') }}" class="btn btn-warning text-dark fw-semibold">
            + Tambah Brand
        </a>
    </div>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <div class="card bg-dark text-light border-secondary shadow-sm">
        <div class="table-responsive">
            <table class="table table-dark table-hover align-middle mb-0">
                <thead>
                    <tr>
                        <th>Logo</th>
                        <th>Nama Brand</th>
                        <th>Negara</th>
                        <th>Tahun</th>
                        <th>Jumlah Parfum</th>
                        <th class="text-end">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($brands as $brand)
                        <tr>
                            <td style="width: 70px;">
                                @if($brand->logo_path)
                                    @php
                                        $logoSrc = Str::startsWith($brand->logo_path, ['http://', 'https://'])
                                            ? $brand->logo_path
                                            : asset('storage/' . $brand->logo_path);
                                    @endphp
                                    <img src="{{ $logoSrc }}" alt="{{ $brand->name }}" class="rounded bg-white p-1 object-fit-contain" style="width: 48px; height: 48px;" onerror="this.style.display='none';">
                                @else
                                    <span class="badge bg-warning text-dark">{{ strtoupper(substr($brand->name, 0, 2)) }}</span>
                                @endif
                            </td>
                            <td class="fw-bold text-warning">{{ $brand->name }}</td>
                            <td>{{ $brand->country }}</td>
                            <td>{{ $brand->established_year ?? '-' }}</td>
                            <td>{{ $brand->perfumes_count ?? 0 }}</td>
                            <td class="text-end">
                                <a href="{{ route('brands.show', $brand->slug) }}" class="btn btn-outline-light btn-sm">Lihat</a>
                                <a href="{{ route('admin.brands.edit', $brand->id) }}" class="btn btn-outline-warning btn-sm">Edit</a>
                                <form action="{{ route('admin.brands.destroy', $brand->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus brand ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-outline-danger btn-sm">Hapus</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center py-4 text-muted">Belum ada data brand.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection