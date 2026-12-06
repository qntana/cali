<?php
namespace App\Http\Controllers\Staff;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class OrderController extends Controller
{
    public function index(Request $r)
    {
        $orders = Order::with('user')->when($r->status, fn ($q) => $q->where('status', $r->status))->latest()->paginate(12)->withQueryString();
        return view('staff.orders.index', compact('orders'));
    }

    public function show(Order $order) { return view('staff.orders.show', ['order' => $order->load('user', 'details')]); }

    public function status(Request $r, Order $order)
    {
        $new = $r->validate(['status' => ['required', Rule::in(Order::STATUSES)]])['status'];
        DB::transaction(function () use ($order, $new) {
            if ($new === 'cancelled' && $order->status !== 'cancelled') { // kembalikan stok
                foreach ($order->details as $d) if ($d->product) $d->product->increment('stock', $d->qty);
            }
            $order->update(['status' => $new]);
        });
        return back()->with('success', 'Status pesanan diperbarui.');
    }
}
