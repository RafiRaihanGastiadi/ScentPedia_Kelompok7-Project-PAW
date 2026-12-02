<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Brand;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;

class BrandController extends Controller
{
    public function index()
    {
        $brands = Brand::withCount('perfumes')->orderBy('name')->get();

        return view('admin.brands.index', compact('brands'));
    }

    public function create()
    {
        return view('admin.brands.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255|unique:brands,name',
            'country' => 'required|string|max:255',
            'established_year' => 'nullable|integer|min:1500|max:' . date('Y'),
            'brand_character' => 'nullable|string|max:255',
            'short_description' => 'nullable|string',
            'uniqueness_description' => 'nullable|string',
            'logo' => 'nullable|image|mimes:jpg,jpeg,jpe,png,webp,svg|max:2048',
            'logo_url' => 'nullable|string|max:255',
        ]);

        $logoPath = $validated['logo_url'] ?? null;

        if ($request->hasFile('logo')) {
            $logoPath = $request->file('logo')->store('brands', 'public');
        }

        $slug = Str::slug($validated['name']);
        $baseSlug = $slug;
        $counter = 1;
        while (Brand::where('slug', $slug)->exists()) {
            $slug = $baseSlug . '-' . $counter++;
        }

        Brand::create([
            'name' => $validated['name'],
            'slug' => $slug,
            'country' => $validated['country'],
            'established_year' => $validated['established_year'] ?? null,
            'brand_character' => $validated['brand_character'] ?? null,
            'short_description' => $validated['short_description'] ?? null,
            'uniqueness_description' => $validated['uniqueness_description'] ?? null,
            'logo_path' => $logoPath,
        ]);

        return redirect()->route('admin.brands.index')->with('success', 'Brand berhasil ditambahkan.');
    }

    public function edit(Brand $brand)
    {
        return view('admin.brands.edit', compact('brand'));
    }

    public function update(Request $request, Brand $brand)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255|unique:brands,name,' . $brand->id,
            'country' => 'required|string|max:255',
            'established_year' => 'nullable|integer|min:1500|max:' . date('Y'),
            'brand_character' => 'nullable|string|max:255',
            'short_description' => 'nullable|string',
            'uniqueness_description' => 'nullable|string',
            'logo' => 'nullable|image|mimes:jpg,jpeg,jpe,png,webp,svg|max:2048',
            'logo_url' => 'nullable|string|max:255',
        ]);

        $logoPath = $brand->logo_path;

        if ($request->hasFile('logo')) {
            if ($brand->logo_path && !Str::startsWith($brand->logo_path, ['http://', 'https://']) && Storage::disk('public')->exists($brand->logo_path)) {
                Storage::disk('public')->delete($brand->logo_path);
            }
            $logoPath = $request->file('logo')->store('brands', 'public');
        } elseif ($request->filled('logo_url')) {
            $logoPath = $validated['logo_url'];
        }

        $brand->update([
            'name' => $validated['name'],
            'country' => $validated['country'],
            'established_year' => $validated['established_year'] ?? null,
            'brand_character' => $validated['brand_character'] ?? null,
            'short_description' => $validated['short_description'] ?? null,
            'uniqueness_description' => $validated['uniqueness_description'] ?? null,
            'logo_path' => $logoPath,
        ]);

        return redirect()->route('admin.brands.index')->with('success', 'Data brand berhasil diperbarui.');
    }

    public function destroy(Brand $brand)
    {
        if ($brand->logo_path && !Str::startsWith($brand->logo_path, ['http://', 'https://']) && Storage::disk('public')->exists($brand->logo_path)) {
            Storage::disk('public')->delete($brand->logo_path);
        }

        $brand->delete();

        return redirect()->route('admin.brands.index')->with('success', 'Brand berhasil dihapus.');
    }
}