<?php
namespace App\Http\Controllers\Staff;

use App\Http\Controllers\Controller;
use App\Models\Category;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    public function index() { return view('staff.categories.index', ['categories' => Category::withCount('products')->get()]); }
    public function create() { return view('staff.categories.form', ['category' => new Category]); }

    public function store(Request $r)
    {
        Category::create($r->validate(['name' => 'required|string|max:60|unique:categories,name', 'description' => 'nullable|string|max:200']));
        return redirect()->route('staff.categories.index')->with('success', 'Kategori ditambahkan.');
    }

    public function edit(Category $category) { return view('staff.categories.form', compact('category')); }

    public function update(Request $r, Category $category)
    {
        $category->update($r->validate(['name' => 'required|string|max:60|unique:categories,name,' . $category->id, 'description' => 'nullable|string|max:200']));
        return redirect()->route('staff.categories.index')->with('success', 'Kategori diperbarui.');
    }

    public function destroy(Category $category)
    {
        if ($category->products()->exists()) return back()->with('error', 'Kategori masih memiliki produk, tidak bisa dihapus.');
        $category->delete();
        return back()->with('success', 'Kategori dihapus.');
    }
}
