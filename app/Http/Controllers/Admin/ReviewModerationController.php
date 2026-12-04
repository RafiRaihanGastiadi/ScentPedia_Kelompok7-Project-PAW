<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Review;
use Illuminate\Http\Request;

class ReviewModerationController extends Controller
{
    public function index(Request $request)
    {
        $status = $request->query('status', '');
        $rating = $request->query('rating', '');
        $q      = trim((string) $request->query('q', ''));

        $query = Review::with(['user:id,name,email', 'perfume:id,name']);

        if (in_array($status, ['approved', 'pending', 'hidden'], true)) {
            $query->where('status', $status);
        }

        if (in_array((int) $rating, [1, 2, 3, 4, 5], true)) {
            $query->where('rating', (int) $rating);
        }

        if ($q !== '') {
            $query->where(function ($w) use ($q) {
                $w->where('comment', 'like', "%{$q}%")
                  ->orWhereHas('user', fn ($u) => $u->where('name', 'like', "%{$q}%")->orWhere('email', 'like', "%{$q}%"))
                  ->orWhereHas('perfume', fn ($p) => $p->where('name', 'like', "%{$q}%"));
            });
        }

        $reviews = $query->latest()->paginate(15)->withQueryString();

        $stats = [
            'all'      => Review::count(),
            'approved' => Review::where('status', 'approved')->count(),
            'pending'  => Review::where('status', 'pending')->count(),
            'hidden'   => Review::where('status', 'hidden')->count(),
        ];

        return view('admin.reviews.index', compact('reviews', 'stats', 'status', 'rating', 'q'));
    }

    public function updateStatus(Request $request, Review $review)
    {
        $validated = $request->validate([
            'status'          => ['required', 'in:approved,hidden'],
            'moderation_note' => ['nullable', 'string', 'max:255'],
        ]);

        $review->update([
            'status'          => $validated['status'],
            'moderation_note' => $validated['status'] === 'hidden'
                ? ($validated['moderation_note'] ?: 'Disembunyikan oleh moderator karena melanggar pedoman komunitas.')
                : null,
        ]);

        $label = $validated['status'] === 'approved' ? 'ditampilkan ke publik' : 'disembunyikan dari publik';

        return back()->with('success', "Ulasan oleh {$review->user->name} berhasil {$label}.");
    }

    public function destroy(Review $review)
    {
        $review->delete();

        return back()->with('success', 'Ulasan berhasil dihapus secara permanen.');
    }
}