<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    /**
     * GET /category
     * Menampilkan list data Category.
     */
    public function index()
    {
        $categories = Category::latest()->get();

        return view('pages.category.index', compact('categories'));
    }

    /**
     * GET /category/create
     * Menampilkan form untuk membuat data Category baru.
     */
    public function create()
    {
        return view('pages.category.create');
    }

    /**
     * POST /category
     * Menyimpan data baru ke tabel Category.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name'        => 'required|string|max:255',
            'description' => 'required|string',
        ]);

        Category::create($validated);

        return redirect()->route('category.index')
            ->with('success', 'Category berhasil ditambahkan.');
    }

    /**
     * GET /category/{id}
     * Menampilkan detail data Category dengan id tertentu.
     */
    public function show(string $id)
    {
        $category = Category::with('products')->findOrFail($id);

        return view('pages.category.show', compact('category'));
    }

    /**
     * GET /category/{id}/edit
     * Menampilkan form untuk edit Category dengan id tertentu.
     */
    public function edit(string $id)
    {
        $category = Category::findOrFail($id);

        return view('pages.category.edit', compact('category'));
    }

    /**
     * PUT /category/{id}
     * Menyimpan perubahan data Category (update) untuk id tertentu.
     */
    public function update(Request $request, string $id)
    {
        $category = Category::findOrFail($id);

        $validated = $request->validate([
            'name'        => 'required|string|max:255',
            'description' => 'required|string',
        ]);

        $category->update($validated);

        return redirect()->route('category.index')
            ->with('success', 'Category berhasil diupdate.');
    }

    /**
     * DELETE /category/{id}
     * Menghapus data Category dengan id tertentu.
     */
    public function destroy(string $id)
    {
        $category = Category::findOrFail($id);
        $category->delete();

        return redirect()->route('category.index')
            ->with('success', 'Category berhasil dihapus.');
    }
}
