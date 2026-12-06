<?php
namespace App\Http\Controllers;

use App\Models\{Category, Product};
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
    {
        return view('home', [
            'best' => Product::with('category')->where('is_best_seller', true)->latest()->take(4)->get(),
            'categories' => Category::withCount('products')->get(),
        ]);
    }

    public function menu(Request $r)
    {
        $products = Product::with('category')
            ->when($r->category, fn ($q) => $q->where('category_id', $r->category))
            ->when($r->q, fn ($q) => $q->where('name', 'like', '%' . $r->q . '%'))
            ->orderBy('name')->paginate(9)->withQueryString();
        return view('menu', ['products' => $products, 'categories' => Category::all()]);
    }

    public function show(Product $product)
    {
        return view('product', ['product' => $product->load('category')]);
    }
}
