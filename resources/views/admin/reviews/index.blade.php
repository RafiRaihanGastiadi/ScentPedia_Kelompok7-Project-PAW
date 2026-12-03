@extends('layouts.app')

@section('title', 'Moderasi Ulasan - Admin ScentPedia')

@section('content')
<div class="container py-3">
    <div class="d-flex flex-wrap justify-content-between align-items-center mb-4">
        <div>
            <h3 class="mb-1 fw-bold text-warning">Moderasi Ulasan Komunitas</h3>
            <p class="text-soft small mb-0">Kelola, sembunyikan ulasan tidak pantas, atau hapus ulasan pengguna.</p>
        </div>
    </div>

    {{-- Ringkasan Statistik Moderasi --}}
    <div class="row g-3 mb-4">
        <div class="col-6 col-md-3">
            <div class="card p-3">
                <span class="text-soft small">Total Ulasan</span>
                <h4 class="fw-bold mb-0 mt-1">{{ $stats['all'] }}</h4>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="card p-3">
                <span class="text-soft small">Tampil Publik</span>
                <h4 class="fw-bold text-success mb-0 mt-1">{{ $stats['approved'] }}</h4>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="card p-3">
                <span class="text-soft small">Menunggu Tinjauan</span>
                <h4 class="fw-bold text-warning mb-0 mt-1">{{ $stats['pending'] }}</h4>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="card p-3">
                <span class="text-soft small">Disembunyikan</span>
                <h4 class="fw-bold text-danger mb-0 mt-1">{{ $stats['hidden'] }}</h4>
            </div>
        </div>
    </div>

    {{-- Filter Moderasi --}}
    <div class="card p-3 mb-4">
        <form method="GET" action="{{ route('admin.reviews.index') }}" class="row g-2 align-items-end">
            <div class="col-md-4">
                <label class="form-label small text-warning">Cari Komentar / Pengguna / Parfum</label>
                <input type="text" name="q" value="{{ $q }}" class="form-control bg-dark text-light border-secondary" placeholder="Ketik kata kunci...">
            </div>
            <div class="col-md-3">
                <label class="form-label small text-warning">Status Moderasi</label>
                <select name="status" class="form-select bg-dark text-light border-secondary">
                    <option value="">Semua Status</option>
                    <option value="approved" {{ $status === 'approved' ? 'selected' : '' }}>Tampil Publik (Approved)</option>
                    <option value="pending" {{ $status === 'pending' ? 'selected' : '' }}>Menunggu Tinjauan (Pending)</option>
                    <option value="hidden" {{ $status === 'hidden' ? 'selected' : '' }}>Disembunyikan (Hidden)</option>
                </select>
            </div>
            <div class="col-md-2">
                <label class="form-label small text-warning">Rating</label>
                <select name="rating" class="form-select bg-dark text-light border-secondary">
                    <option value="">Semua Bintang</option>
                    @for ($r = 5; $r >= 1; $r--)
                        <option value="{{ $r }}" {{ (int) $rating === $r ? 'selected' : '' }}>{{ $r }} Bintang</option>
                    @endfor
                </select>
            </div>
            <div class="col-md-3 d-flex gap-2">
                <button type="submit" class="btn btn-warning text-dark fw-bold w-100">Filter</button>
                @if ($q !== '' || $status !== '' || $rating !== '')
                    <a href="{{ route('admin.reviews.index') }}" class="btn btn-outline-secondary">Reset</a>
                @endif
            </div>
        </form>
    </div>

    {{-- Tabel Daftar Ulasan --}}
    <div class="card overflow-hidden">
        <div class="table-responsive">
            <table class="table table-dark table-hover align-middle mb-0">
                <thead>
                    <tr class="text-warning small">
                        <th>Pengguna</th>
                        <th>Parfum</th>
                        <th>Rating</th>
                        <th style="min-width: 260px;">Komentar</th>
                        <th>Status</th>
                        <th class="text-end">Aksi Moderasi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($reviews as $review)
                        <tr>
                            <td>
                                <div class="fw-semibold">{{ $review->user->name ?? 'User Dihapus' }}</div>
                                <div class="text-soft small">{{ $review->user->email ?? '-' }}</div>
                                <div class="text-soft" style="font-size: 11px;">{{ $review->created_at->format('d M Y, H:i') }}</div>
                            </td>
                            <td>
                                @if ($review->perfume)
                                    <a href="{{ route('perfumes.show', $review->perfume->id) }}#ulasan" class="text-warning text-decoration-none fw-semibold">
                                        {{ $review->perfume->name }}
                                    </a>
                                @else
                                    <span class="text-soft">Parfum Dihapus</span>
                                @endif
                            </td>
                            <td class="text-warning text-nowrap">
                                {{ str_repeat('★', $review->rating) }}<span class="text-secondary">{{ str_repeat('★', 5 - $review->rating) }}</span>
                            </td>
                            <td>
                                @if ($review->comment)
                                    <p class="mb-1 small">{{ $review->comment }}</p>
                                @else
                                    <span class="text-soft fst-italic small">(Tanpa komentar teks)</span>
                                @endif
                                @if ($review->moderation_note)
                                    <div class="text-danger small">Catatan: {{ $review->moderation_note }}</div>
                                @endif
                            </td>
                            <td>
                                @if ($review->status === 'approved')
                                    <span class="badge bg-success">Tampil Publik</span>
                                @elseif ($review->status === 'pending')
                                    <span class="badge bg-warning text-dark">Pending</span>
                                @else
                                    <span class="badge bg-danger">Disembunyikan</span>
                                @endif
                            </td>
                            <td class="text-end">
                                <div class="d-inline-flex flex-wrap gap-1 justify-content-end">
                                    @if ($review->status !== 'approved')
                                        <form method="POST" action="{{ route('admin.reviews.status', $review->id) }}">
                                            @csrf
                                            @method('PATCH')
                                            <input type="hidden" name="status" value="approved">
                                            <button type="submit" class="btn btn-sm btn-success">Tampilkan</button>
                                        </form>
                                    @endif

                                    @if ($review->status !== 'hidden')
                                        <form method="POST" action="{{ route('admin.reviews.status', $review->id) }}" onsubmit="const reason = prompt('Alasan menyembunyikan ulasan (opsional):', 'Mengandung kata tidak pantas / spam'); if (reason === null) return false; this.querySelector('[name=moderation_note]').value = reason;">
                                            @csrf
                                            @method('PATCH')
                                            <input type="hidden" name="status" value="hidden">
                                            <input type="hidden" name="moderation_note" value="">
                                            <button type="submit" class="btn btn-sm btn-outline-warning">Sembunyikan</button>
                                        </form>
                                    @endif

                                    <form method="POST" action="{{ route('admin.reviews.destroy', $review->id) }}" onsubmit="return confirm('Hapus permanen ulasan ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-outline-danger">Hapus</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center py-4 text-soft">Belum ada ulasan yang sesuai dengan filter.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="mt-3">
        {{ $reviews->links() }}
    </div>
</div>
@endsection