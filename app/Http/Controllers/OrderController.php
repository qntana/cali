<?php
namespace App\Http\Controllers;

use App\Models\{Order, Product};
use App\Support\Cart;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class OrderController extends Controller
{
    public function checkout()
    {
        abort_if(auth()->check() && auth()->user()->role === 'staff', 403);
        if (Cart::mustScan()) return redirect()->route('start')->with('error', 'Pilih dine-in atau takeaway dulu untuk mulai memesan.');
        $items = Cart::items();
        if ($items->isEmpty()) return redirect()->route('menu')->with('error', 'Keranjang masih kosong.');
        return view('checkout', ['items' => $items]);
    }

    public function store(Request $r)
    {
        abort_if(auth()->check() && auth()->user()->role === 'staff', 403);
        $data = $r->validate([
            'customer_name' => 'required|string|max:100',
            'customer_phone' => 'required|string|max:20',
            'payment_method' => 'required|in:cash,transfer,qris',
            'note' => 'nullable|string|max:300',
        ]);
        if (Cart::mustScan()) return redirect()->route('start')->with('error', 'Pilih dine-in atau takeaway dulu untuk mulai memesan.');
        $cart = Cart::raw();
        if (! $cart) return redirect()->route('menu');

        $type = Cart::type() ?? 'dine_in';
        $table = $type === 'dine_in' ? Cart::table() : null;
        $order = DB::transaction(function () use ($cart, $data, $table, $type) {
            $order = Order::create($data + ['user_id' => auth()->id(), 'table_id' => $table?->id, 'order_type' => $type, 'code' => 'CSA-' . strtoupper(Str::random(8)), 'total' => 0]);
            $total = 0;
            foreach ($cart as $pid => $qty) {
                $p = Product::lockForUpdate()->find($pid);   // harga SELALU dari database
                if (! $p || $p->stock < $qty) {
                    throw ValidationException::withMessages(['cart' => 'Stok ' . ($p->name ?? 'produk') . ' tidak mencukupi.']);
                }
                $order->details()->create(['product_id' => $p->id, 'product_name' => $p->name, 'qty' => $qty,
                    'price' => $p->price, 'subtotal' => $p->price * $qty]);
                $p->decrement('stock', $qty);
                $total += $p->price * $qty;
            }
            $order->update(['total' => $total]);
            return $order;
        });
        Cart::clear();
        session()->push('my_orders', $order->code); // izinkan tamu melihat pesanannya
        return redirect()->route('order.view', $order->code)->with('success', 'Pesanan berhasil dibuat! Simpan kode pesanan: ' . $order->code);
    }

    // Lihat pesanan lewat kode: hanya untuk pemilik (login) atau yang baru memesan / lolos pelacakan
    public function view($code)
    {
        $order = Order::with('details')->where('code', $code)->firstOrFail();
        $ok = in_array($code, session('my_orders', [])) || (auth()->check() && $order->user_id === auth()->id());
        abort_unless($ok, 404);
        return view('orders.show', compact('order'));
    }

    public function trackForm() { return view('track'); }

    public function track(Request $r)
    {
        $d = $r->validate(['code' => 'required|string', 'phone' => 'required|string']);
        $order = Order::where('code', strtoupper(trim($d['code'])))->where('customer_phone', trim($d['phone']))->first();
        if (! $order) return back()->withErrors(['code' => 'Kode pesanan atau nomor HP tidak cocok.'])->withInput();
        session()->push('my_orders', $order->code);
        return redirect()->route('order.view', $order->code);
    }

    public function index()
    {
        return view('orders.index', ['orders' => auth()->user()->orders()->latest()->paginate(10)]);
    }

    public function show($id)
    {
        $order = auth()->user()->orders()->with('details')->findOrFail($id);
        return view('orders.show', compact('order'));
    }
}
