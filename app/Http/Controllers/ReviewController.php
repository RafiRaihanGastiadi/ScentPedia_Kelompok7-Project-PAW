<?php

namespace App\Http\Controllers;

use App\Models\Perfume;
use App\Models\Review;
use Illuminate\Http\Request;

class ReviewController extends Controller
{
    public function store(Request $request, Perfume $perfume)
    {
        $validated = $request->validate([
            'rating'  => ['required', 'integer', 'min:1', 'max:5'],
            'comment' => ['nullable', 'string', 'max:1000'],
        ], [
            'rating.required' => 'Silakan pilih rating bintang 1 sampai 5.',
            'rating.min'      => 'Rating minimal 1 bintang.',
            'rating.max'      => 'Rating maksimal 5 bintang.',
            'comment.max'     => 'Komentar maksimal 1000 karakter.',
        ]);

        $existing = Review::where('perfume_id', $perfume->id)
            ->where('user_id', auth()->id())
            ->first();

        // Jika ulasan sebelumnya disembunyikan admin dan user mengeditnya, status menjadi 'pending' untuk ditinjau ulang
        $nextStatus = ($existing && $existing->status === 'hidden') ? 'pending' : 'approved';

        Review::updateOrCreate(
            [
                'perfume_id' => $perfume->id,
                'user_id'    => auth()->id(),
            ],
            [
                'rating'          => $validated['rating'],
                'comment'         => $validated['comment'] ?? null,
                'status'          => $nextStatus,
                'moderation_note' => $nextStatus === 'pending' ? $existing->moderation_note : null,
            ]
        );

        $message = $nextStatus === 'pending'
            ? 'Ulasan diperbarui dan sedang menunggu peninjauan ulang moderator.'
            : ($existing ? 'Ulasan Anda berhasil diperbarui.' : 'Terima kasih! Ulasan Anda berhasil dikirim.');

        return redirect()
            ->to(route('perfumes.show', $perfume->id) . '#ulasan')
            ->with('status', $message);
    }

    public function destroy(Review $review)
    {
        if ($review->user_id !== auth()->id() && (auth()->user()->role ?? null) !== 'admin') {
            abort(403);
        }

        $perfumeId = $review->perfume_id;
        $review->delete();

        return redirect()
            ->to(route('perfumes.show', $perfumeId) . '#ulasan')
            ->with('status', 'Ulasan Anda berhasil dihapus.');
    }
}