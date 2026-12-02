<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Perfume;
use App\Models\Brand;

class CatalogController extends Controller
{
    public function index(Request $request)
    {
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
        $perfume = Perfume::with('brand')->findOrFail($id);

        return "<h1>Halaman Detail Parfum</h1>" .
               "<p><strong>Nama:</strong> " . $perfume->name . "</p>" .
               "<p><strong>Brand:</strong> " . ($perfume->brand->name ?? '-') . "</p>" .
               "<p><strong>Harga:</strong> " . $perfume->price_range . "</p>" .
               "<hr><p><i>Halaman ini siap diintegrasikan dengan view detail dari Baldy.</i></p>";
    }
}