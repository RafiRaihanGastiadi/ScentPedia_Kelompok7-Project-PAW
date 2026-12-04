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

        $query = Perfume::with(['brand', 'variants'])
            ->withCount('reviews')
            ->withAvg('reviews', 'rating');

        // 1. Filter kata kunci pencarian (q) / Nama Brand / Catatan Aroma
        if ($q !== '') {
            $query->where(function ($w) use ($q) {
                $w->where('name', 'like', "%{$q}%")
                  ->orWhere('top_notes', 'like', "%{$q}%")
                  ->orWhere('middle_notes', 'like', "%{$q}%")
                  ->orWhere('base_notes', 'like', "%{$q}%")
                  ->orWhereHas('brand', fn ($b) => $b->where('name', 'like', "%{$q}%"));
            });
        }

        // 2. Filter eksplisit berdasarkan brand_id
        if ($request->filled('brand_id')) {
            $query->where('brand_id', $request->brand_id);
        }

        // 3. Filter berdasarkan occasion
        if ($request->has('occasion') && is_array($request->occasion)) {
            $query->where(function ($w) use ($request) {
                foreach ($request->occasion as $occ) {
                    $w->orWhere('occasion', 'LIKE', '%' . $occ . '%');
                }
            });
        }

        // 4. Filter Tipe Brand (Lokal, Designer, Niche, Timur Tengah)
        if ($request->filled('brand_types') && is_array($request->brand_types)) {
            $brandTypes = $request->brand_types;
            $query->whereHas('brand', function ($b) use ($brandTypes) {
                $b->where(function ($sub) use ($brandTypes) {
                    $sub->whereIn('type', $brandTypes);

                    // Fallback HANYA dijalankan jika kolom 'type' masih kosong/NULL
                    $sub->orWhere(function ($fallback) use ($brandTypes) {
                        $fallback->where(function ($qNull) {
                            $qNull->whereNull('type')->orWhere('type', '');
                        })->where(function ($qChar) use ($brandTypes) {
                            foreach ($brandTypes as $type) {
                                if ($type === 'Lokal') {
                                    $qChar->orWhere('country', 'like', '%Indonesia%');
                                } elseif ($type === 'Timur Tengah') {
                                    $qChar->orWhereIn('country', ['UAE', 'United Arab Emirates', 'Saudi Arabia', 'Oman', 'Kuwait'])
                                          ->orWhere('brand_character', 'like', '%Oriental%')
                                          ->orWhere('brand_character', 'like', '%Oud%');
                                } elseif ($type === 'Designer') {
                                    $qChar->orWhere('brand_character', 'like', '%Luxury%')
                                          ->orWhere('brand_character', 'like', '%Designer%');
                                } elseif ($type === 'Niche') {
                                    $qChar->orWhere('brand_character', 'like', '%Niche%')
                                          ->orWhere('brand_character', 'like', '%Artisan%');
                                }
                            }
                        });
                    });
                });
            });
        }

        // 5. Filter Kategori Aroma / Notes (Top, Middle, Base Notes)
        if ($request->filled('note')) {
            $noteMap = [
                'Bergamot' => ['Bergamot', 'Citrus', 'Lemon', 'Mandarin', 'Orange', 'Grapefruit', 'Yuzu', 'Lime'],
                'Vanilla'  => ['Vanilla', 'Tonka', 'Caramel', 'Praline', 'Honey', 'Sweet', 'Benzoin'],
                'Woody'    => ['Wood', 'Cedar', 'Sandalwood', 'Vetiver', 'Patchouli', 'Guaiac', 'Pine', 'Oakmoss'],
                'Oud'      => ['Oud', 'Agarwood', 'Incense', 'Frankincense', 'Myrrh', 'Oriental', 'Saffron'],
                'Floral'   => ['Floral', 'Rose', 'Jasmine', 'Iris', 'Tuberose', 'Lily', 'Freesia', 'Peony', 'Neroli', 'Violet', 'Lavender'],
                'Amber'    => ['Amber', 'Cinnamon', 'Nutmeg', 'Cardamom', 'Pepper', 'Clove', 'Spicy', 'Tobacco'],
                'Fresh'    => ['Fresh', 'Aquatic', 'Marine', 'Sea Salt', 'White Musk', 'Green Tea', 'Mint', 'Water'],
            ];

            $keywords = $noteMap[$request->note] ?? [$request->note];

            $query->where(function ($w) use ($keywords) {
                foreach ($keywords as $kw) {
                    $w->orWhere('top_notes', 'like', "%{$kw}%")
                      ->orWhere('middle_notes', 'like', "%{$kw}%")
                      ->orWhere('base_notes', 'like', "%{$kw}%");
                }
            });
        }

        // Ekstrak angka harga awal dari teks price_range (misal "Rp 390.000 - Rp 450.000 (100ml)" -> 390000)
        $cleanPrice = "REPLACE(REPLACE(REPLACE(REPLACE(SUBSTRING_INDEX(SUBSTRING_INDEX(price_range, '-', 1), '(', 1), 'Rp', ''), 'rp', ''), '.', ''), ' ', '')";
        $numericPriceSql = "CAST({$cleanPrice} AS UNSIGNED)";

        // 6. Filter Rentang Anggaran / Budget
        if ($request->filled('budget')) {
            switch ($request->budget) {
                case 'under_300k':
                    $query->whereRaw("{$numericPriceSql} > 0 AND {$numericPriceSql} < 300000");
                    break;
                case '300k_1m':
                    $query->whereRaw("{$numericPriceSql} BETWEEN 300000 AND 1000000");
                    break;
                case '1m_2m':
                    $query->whereRaw("{$numericPriceSql} BETWEEN 1000001 AND 2000000");
                    break;
                case 'above_2m':
                    $query->whereRaw("{$numericPriceSql} > 2000000");
                    break;
            }
        }

        // 7. Sorting
        $sort = $request->get('sort', 'latest');
        switch ($sort) {
            case 'price_low':
                $query->orderByRaw("{$numericPriceSql} ASC");
                break;
            case 'price_high':
                $query->orderByRaw("{$numericPriceSql} DESC");
                break;
            case 'rating_desc':
                $query->orderByDesc('reviews_avg_rating');
                break;
            case 'latest':
            default:
                $query->latest();
                break;
        }

        $perfumes = $query->paginate(12)->appends($request->query());
        $brands = Brand::all();

        $brandTypeOptions = ['Lokal', 'Designer', 'Niche', 'Timur Tengah'];
        $noteCategories = [
            'Bergamot' => 'Citrus / Bergamot',
            'Vanilla'  => 'Sweet / Vanilla',
            'Woody'    => 'Woody / Cedar / Sandalwood',
            'Oud'      => 'Oud / Oriental',
            'Floral'   => 'Floral / Rose / Jasmine',
            'Amber'    => 'Amber / Warm Spicy',
            'Fresh'    => 'Fresh / Aquatic / Musk',
        ];

        return view('catalog.index', compact(
            'perfumes',
            'brands',
            'q',
            'brandTypeOptions',
            'noteCategories'
        ));
    }

    public function show($id)
    {
        return app(\App\Http\Controllers\PerfumeDetailController::class)->show($id);
    }
}