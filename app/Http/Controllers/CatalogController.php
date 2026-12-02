<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Perfume;
use App\Models\Brand;

class CatalogController extends Controller
{
    public function index(Request $request)
    {
    $q = trim((string) $request->query('q', ''));
    $perfumes = Perfume::with('brand')
        ->when($q !== '', function ($query) use ($q) {
            $query->where(function ($w) use ($q) {
                $w->where('name', 'like', "%{$q}%")
                  ->orWhereHas('brand', fn ($b) => $b->where('name', 'like', "%{$q}%"));
            });
        })
        ->latest()
        ->paginate(12)
        ->withQueryString();   // supaya pencarian tetap aktif saat pindah halaman

    return view('catalog.index', compact('perfumes', 'q'));

        $query = Perfume::with('brand');

        if ($request->filled('brand_id')) {
            $query->where('brand_id', $request->brand_id);
        }

        if ($request->has('occasion') && is_array($request->occasion)) {
            $query->where(function ($q) use ($request) {
                foreach ($request->occasion as $occ) {
                    $q->orWhere('occasion', 'LIKE', '%' . $occ . '%');
                }
            });
        }

        $sort = $request->get('sort', 'latest'); 

        switch ($sort) {
            case 'price_low':
                $query->orderBy('price_range', 'asc');
                break;
            case 'price_high':
                $query->orderBy('price_range', 'desc');
                break;
            case 'latest':
            default:
                $query->latest(); 
                break;
        }

        $perfumes = $query->paginate(9)->withQueryString();
        
        $brands = Brand::all();

        return view('perfumes.index', compact('perfumes', 'brands'));
    }
    
    public function show($id)
{
    // Halaman detail parfum (piramida aroma, harga per varian, ulasan, wishlist
    return app(\App\Http\Controllers\PerfumeDetailController::class)->show($id);
}
}