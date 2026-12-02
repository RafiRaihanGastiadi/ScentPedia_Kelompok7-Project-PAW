<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Perfume;
use App\Models\Brand;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class PerfumeController extends Controller
{
    // 1. Menampilkan daftar parfum
    public function index()
    {
        $perfumes = Perfume::with('brand')->get();
        return view('admin.perfumes.index', compact('perfumes'));
    }

    // 2. Menampilkan form tambah parfum
    public function create()
    {
        $brands = Brand::all();
        return view('admin.perfumes.create', compact('brands'));
    }

    // 3. Menyimpan data parfum baru
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'brand_id' => 'required|exists:brands,id',
            'price_range' => 'required|string|max:255',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
        ]);

        $data = [
            'name' => $request->name,
            'brand_id' => $request->brand_id,
            'price_range' => $request->price_range,
            'occasion' => $request->occasion ?? $request->situation,
        ];

        if ($request->hasFile('image')) {
            $data['image_path'] = $request->file('image')->store('uploads/perfumes', 'public');
        }

        Perfume::create($data);

        return redirect()->route('admin.perfumes.index')->with('success', 'Parfum berhasil ditambahkan!');
    }

    // 4. Menampilkan form edit parfum
    public function edit($id)
    {
        $perfume = Perfume::findOrFail($id);
        $brands = Brand::all();
        return view('admin.perfumes.edit', compact('perfume', 'brands'));
    }

    // 5. Memperbarui data parfum
    public function update(Request $request, $id)
    {
        $perfume = Perfume::findOrFail($id);

        $request->validate([
            'name' => 'required|string|max:255',
            'brand_id' => 'required|exists:brands,id',
            'price_range' => 'required|string|max:255',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
        ]);

        $data = [
            'name' => $request->name,
            'brand_id' => $request->brand_id,
            'price_range' => $request->price_range,
            'occasion' => $request->occasion ?? $request->situation,
        ];

        if ($request->hasFile('image')) {
            $oldImage = $perfume->image_path ?? $perfume->image;
            if ($oldImage && Storage::disk('public')->exists($oldImage)) {
                Storage::disk('public')->delete($oldImage);
            }
            $data['image_path'] = $request->file('image')->store('uploads/perfumes', 'public');
        }

        $perfume->update($data);

        return redirect()->route('admin.perfumes.index')->with('success', 'Data parfum berhasil diperbarui!');
    }

    // 6. Menghapus data parfum
    public function destroy($id)
    {
        $perfume = Perfume::findOrFail($id);

        $image = $perfume->image_path ?? $perfume->image;
        if ($image && Storage::disk('public')->exists($image)) {
            Storage::disk('public')->delete($image);
        }

        $perfume->delete();

        return redirect()->route('admin.perfumes.index')->with('success', 'Parfum berhasil dihapus!');
    }
}