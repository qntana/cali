<?php
namespace App\Http\Controllers;

use App\Models\Product;
use App\Support\Cart;
use Illuminate\Http\Request;

class CartController extends Controller
{
    public function index() { return view('cart', ['items' => Cart::items()]); }

    public function add(Request $r, Product $product)
    {
        abort_if(auth()->check() && auth()->user()->role === 'staff', 403);
        if (Cart::mustScan()) return redirect()->route('start')->with('error', 'Pilih dine-in atau takeaway dulu untuk mulai memesan.');
        $qty = $r->validate(['qty' => 'nullable|integer|min:1|max:50'])['qty'] ?? 1;
        if ($product->stock < 1) return back()->with('error', 'Stok produk habis.');
        Cart::set($product->id, min(Cart::qty($product->id) + $qty, $product->stock));
        return back()->with('success', $product->name . ' ditambahkan ke keranjang.');
    }

    public function update(Request $r, $id)
    {
        $product = Product::findOrFail($id);
        $qty = $r->validate(['qty' => 'required|integer|min:1|max:50'])['qty'];
        Cart::set($product->id, min($qty, $product->stock));
        return back()->with('success', 'Jumlah diperbarui.');
    }

    public function remove($id)
    {
        Cart::remove($id);
        return back()->with('success', 'Item dihapus dari keranjang.');
    }
}
