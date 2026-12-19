<?php

namespace App\Http\Controllers;

use App\Http\Requests\CategoryRequest;
use App\Models\Category;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class CategoryController extends Controller
{
    public function index(): View
    {
        $categories = Category::query()
            ->withCount('items')
            ->orderBy('name')
            ->get();

        return view('categories.index', compact('categories'));
    }

    public function store(CategoryRequest $request): RedirectResponse
    {
        $category = Category::query()->create([
            'name' => trim($request->validated('name')),
        ]);

        return redirect()
            ->route('categories.index')
            ->with('success', sprintf('Kategori %s berhasil ditambahkan.', $category->name));
    }

    public function update(CategoryRequest $request, Category $category): RedirectResponse
    {
        $category->update([
            'name' => trim($request->validated('name')),
        ]);

        return redirect()
            ->route('categories.index')
            ->with('success', sprintf('Kategori %s berhasil diperbarui.', $category->name));
    }

    public function destroy(Category $category): RedirectResponse
    {
        $name = $category->name;
        $category->delete();

        return redirect()
            ->route('categories.index')
            ->with('success', sprintf('Kategori %s dihapus. Barang terkait tetap dipertahankan tanpa kategori.', $name));
    }
}
