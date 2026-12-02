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
        $query = Perfume::with('brand');

        // Filter berdasarkan kata kunci pencarian (q) / Nama Brand
        if ($q !== '') {
            $query->where(function ($w) use ($q) {
                $w->where('name', 'like', "%{$q}%")
                  ->orWhereHas('brand', fn ($b) => $b->where('name', 'like', "%{$q}%"));
            });
        }

        // Filter eksplisit berdasarkan brand_id (jika ada)
        if ($request->filled('brand_id')) {
            $query->where('brand_id', $request->brand_id);
        }

        // Filter berdasarkan occasion (jika ada)
        if ($request->has('occasion') && is_array($request->occasion)) {
            $query->where(function ($w) use ($request) {
                foreach ($request->occasion as $occ) {
                    $w->orWhere('occasion', 'LIKE', '%' . $occ . '%');
                }
            });
        }

        // Sorting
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

        $perfumes = $query->paginate(12)->withQueryString();
        $brands = Brand::all();

        return view('catalog.index', compact('perfumes', 'brands', 'q'));
    }

    public function show($id)
    {
        return app(\App\Http\Controllers\PerfumeDetailController::class)->show($id);
    }
}