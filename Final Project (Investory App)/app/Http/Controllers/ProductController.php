<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ProductController extends Controller
{
    /**
     * GET /product
     * List semua product beserta nama category-nya (relasi).
     */
    public function index()
    {
        $products = Product::with('category')->latest()->get();

        return view('pages.product.index', compact('products'));
    }

    /**
     * GET /product/create
     */
    public function create()
    {
        $categories = Category::all();

        return view('pages.product.create', compact('categories'));
    }

    /**
     * POST /product
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name'        => 'required|string|max:255',
            'description' => 'required|string',
            'price'       => 'required|integer|min:0',
            'stock'       => 'required|integer|min:0',
            'category_id' => 'required|exists:categories,id',
            'image'       => 'required|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        // Simpan file gambar ke storage/app/public/products
        $path = $request->file('image')->store('products', 'public');
        $validated['image'] = $path;

        Product::create($validated);

        return redirect()->route('product.index')
            ->with('success', 'Product berhasil ditambahkan.');
    }

    /**
     * GET /product/{id}
     */
    public function show(string $id)
    {
        $product = Product::with(['category', 'transactions.user'])->findOrFail($id);

        return view('pages.product.show', compact('product'));
    }

    /**
     * GET /product/{id}/edit
     */
    public function edit(string $id)
    {
        $product = Product::findOrFail($id);
        $categories = Category::all();

        return view('pages.product.edit', compact('product', 'categories'));
    }

    /**
     * PUT /product/{id}
     */
    public function update(Request $request, string $id)
    {
        $product = Product::findOrFail($id);

        $validated = $request->validate([
            'name'        => 'required|string|max:255',
            'description' => 'required|string',
            'price'       => 'required|integer|min:0',
            'stock'       => 'required|integer|min:0',
            'category_id' => 'required|exists:categories,id',
            'image'       => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        if ($request->hasFile('image')) {
            // Hapus gambar lama supaya tidak menumpuk file yang tidak terpakai
            if ($product->image) {
                Storage::disk('public')->delete($product->image);
            }
            $validated['image'] = $request->file('image')->store('products', 'public');
        }

        $product->update($validated);

        return redirect()->route('product.index')
            ->with('success', 'Product berhasil diupdate.');
    }

    /**
     * DELETE /product/{id}
     */
    public function destroy(string $id)
    {
        $product = Product::findOrFail($id);

        if ($product->image) {
            Storage::disk('public')->delete($product->image);
        }

        $product->delete();

        return redirect()->route('product.index')
            ->with('success', 'Product berhasil dihapus.');
    }
}
