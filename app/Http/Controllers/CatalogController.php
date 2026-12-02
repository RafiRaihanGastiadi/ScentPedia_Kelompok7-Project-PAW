<?php

namespace App\Http\Controllers;

use App\Models\Perfume;

class CatalogController extends Controller
{
    public function index()
    {
        $perfumes = Perfume::with('brand')->latest()->paginate(12);

        return view('catalog.index', compact('perfumes'));
    }
}
