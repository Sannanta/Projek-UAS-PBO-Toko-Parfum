<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage; // Penting untuk hapus gambar

class ProductController extends Controller
{
    // 1. INDEX: Menampilkan daftar data
    public function index()
    {
        $products = Product::latest()->get();
        return view('products.index', compact('products'));
    }

    // 2. CREATE: Menampilkan form tambah
    public function create()
    {
        return view('products.create');
    }

    // 3. STORE: Menyimpan data baru
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'price' => 'required|numeric',
            'stock' => 'required|integer',
            'description' => 'nullable|string',
            'image' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        $imagePath = null;
        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('products', 'public');
        }

        Product::create([
            'name' => $request->name,
            'price' => $request->price,
            'stock' => $request->stock,
            'description' => $request->description,
            'image' => $imagePath,
        ]);

        return redirect()->route('products.index')->with('success', 'Parfum berhasil ditambahkan!');
    }

    // 4. EDIT: Menampilkan form edit
    public function edit(Product $product)
    {
        return view('products.edit', compact('product'));
    }

    // 5. UPDATE: Menyimpan perubahan data
    public function update(Request $request, Product $product)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'price' => 'required|numeric',
            'stock' => 'required|integer',
            'description' => 'nullable|string',
            'image' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        if ($request->hasFile('image')) {
            if ($product->image) {
                Storage::delete('public/' . $product->image);
            }
            $imagePath = $request->file('image')->store('products', 'public');
            $product->image = $imagePath;
        }

        $product->update([
            'name' => $request->name,
            'price' => $request->price,
            'stock' => $request->stock,
            'description' => $request->description,
            // image otomatis terupdate jika ada logic di atas, jika tidak dia tetap pakai yang lama di DB tapi harusnya kita handle manual assignment jika field image tidak fillable saat update partial. 
            // Namun cara paling aman untuk update partial image adalah seperti ini:
        ]);
        
        // Pastikan image tersimpan ke DB jika ada perubahan
        if ($request->hasFile('image')) {
             $product->update(['image' => $product->image]);
        }

        return redirect()->route('products.index')->with('success', 'Data parfum berhasil diperbarui!');
    }

    // 6. DESTROY: Menghapus data
    public function destroy(Product $product)
    {
        if ($product->image) {
            Storage::delete('public/' . $product->image);
        }

        $product->delete();

        return redirect()->route('products.index')->with('success', 'Parfum berhasil dihapus!');
    }
}