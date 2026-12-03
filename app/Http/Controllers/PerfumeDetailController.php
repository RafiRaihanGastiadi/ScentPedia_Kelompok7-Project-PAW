<?php

namespace App\Http\Controllers;

use App\Models\Perfume;

/**
 * Halaman detail parfum untuk sisi pengguna (publik, user, dan admin yang melihat katalog).
 * Dipisahkan dari Admin\PerfumeController agar namanya tidak tertukar.
 */
class PerfumeDetailController extends Controller
{
    public function show(string $id_parfum)
    {
        // 1. Data produk + brand + varian harga, plus agregat rating (rata-rata & jumlah).
        $perfume = Perfume::with(['brand', 'variants'])
            ->withAvg('reviews', 'rating')
            ->withCount('reviews')
            ->findOrFail($id_parfum);

        // 2. Ulasan komunitas (5 per halaman) + sebaran bintang 1–5.
        $reviews = $perfume->reviews()
            ->with('user:id,name')
            ->latest()
            ->paginate(5, ['*'], 'ulasan')
            ->fragment('ulasan');

        $distribution = $perfume->reviews()
            ->selectRaw('rating, COUNT(*) as total')
            ->groupBy('rating')
            ->pluck('total', 'rating');

        // 3. Status wishlist, hanya diperiksa jika pengguna login.
        $isWishlisted = auth()->check()
            && $perfume->wishlistedBy()->whereKey(auth()->id())->exists();

        return view('perfumes.show', compact('perfume', 'reviews', 'distribution', 'isWishlisted'));
    }
}