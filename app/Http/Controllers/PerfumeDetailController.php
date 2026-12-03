<?php

namespace App\Http\Controllers;

use App\Models\Perfume;

class PerfumeDetailController extends Controller
{
    public function show(string $id_parfum)
    {
        // 1. Data produk + brand + varian harga, plus agregat rating hanya dari ulasan approved.
        $perfume = Perfume::with(['brand', 'variants'])
            ->withAvg(['reviews' => fn ($q) => $q->where('status', 'approved')], 'rating')
            ->withCount(['reviews' => fn ($q) => $q->where('status', 'approved')])
            ->findOrFail($id_parfum);

        // 2. Ulasan komunitas yang lolos moderasi (5 per halaman) + sebaran bintang 1–5.
        $reviews = $perfume->reviews()
            ->where('status', 'approved')
            ->with('user:id,name')
            ->latest()
            ->paginate(5, ['*'], 'ulasan')
            ->fragment('ulasan');

        $distribution = $perfume->reviews()
            ->where('status', 'approved')
            ->selectRaw('rating, COUNT(*) as total')
            ->groupBy('rating')
            ->pluck('total', 'rating');

        // 3. Data ulasan milik user yang sedang login (jika sudah pernah mengulas).
        $userReview = auth()->check()
            ? $perfume->reviews()->where('user_id', auth()->id())->first()
            : null;

        // 4. Status wishlist.
        $isWishlisted = auth()->check()
            && $perfume->wishlistedBy()->whereKey(auth()->id())->exists();

        return view('perfumes.show', compact(
            'perfume',
            'reviews',
            'distribution',
            'userReview',
            'isWishlisted'
        ));
    }
}