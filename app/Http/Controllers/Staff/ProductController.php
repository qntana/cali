<?php
namespace App\Http\Controllers\Staff;

use App\Http\Controllers\Controller;
use App\Models\{Category, Product};
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ProductController extends Controller
{
    private function rules(): array
    {
        return ['name' => 'required|string|max:120', 'category_id' => 'required|exists:categories,id',
            'description' => 'nullable|string|max:1000', 'price' => 'required|integer|min:0',
            'stock' => 'required|integer|min:0', 'image' => 'nullable|image|max:2048'];
    }

    public function index() { return view('staff.products.index', ['products' => Product::with('category')->latest()->paginate(10)]); }
    public function create() { return view('staff.products.form', ['product' => new Product, 'categories' => Category::all()]); }

    public function store(Request $r)
    {
        $d = $r->validate($this->rules());
        $d['is_best_seller'] = $r->boolean('is_best_seller');
        if ($r->hasFile('image')) $d['image'] = $r->file('image')->store('products', 'public');
        Product::create($d);
        return redirect()->route('staff.products.index')->with('success', 'Produk ditambahkan.');
    }

    public function edit(Product $product) { return view('staff.products.form', ['product' => $product, 'categories' => Category::all()]); }

    public function update(Request $r, Product $product)
    {
        $d = $r->validate($this->rules());
        $d['is_best_seller'] = $r->boolean('is_best_seller');
        if ($r->hasFile('image')) {
            if ($product->image) Storage::disk('public')->delete($product->image);
            $d['image'] = $r->file('image')->store('products', 'public');
        }
        $product->update($d);
        return redirect()->route('staff.products.index')->with('success', 'Produk diperbarui.');
    }

    public function destroy(Product $product)
    {
        if ($product->image) Storage::disk('public')->delete($product->image);
        $product->delete();
        return back()->with('success', 'Produk dihapus.');
    }
}
