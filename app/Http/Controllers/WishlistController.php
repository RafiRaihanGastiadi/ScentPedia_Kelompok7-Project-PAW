<?php

namespace App\Http\Controllers;

use App\Models\Perfume;
use Illuminate\Http\Request;

class WishlistController extends Controller
{
    public function index(Request $request)
    {
        $perfumes = $request->user()
            ->wishlistPerfumes()
            ->with('brand')
            ->latest('wishlists.created_at')
            ->paginate(12);

        return view('wishlist.index', compact('perfumes'));
    }

    public function store(Request $request, Perfume $perfume)
    {
        $request->user()->wishlists()->firstOrCreate(['perfume_id' => $perfume->id]);

        return back()->with('success', "{$perfume->name} ditambahkan ke wishlist.");
    }

    public function destroy(Request $request, Perfume $perfume)
    {
        $request->user()->wishlists()->where('perfume_id', $perfume->id)->delete();

        return back()->with('success', "{$perfume->name} dihapus dari wishlist.");
    }
}
