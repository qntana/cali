<?php
namespace App\Http\Controllers\Staff;

use App\Http\Controllers\Controller;
use App\Models\{Category, Order, Product, User};

class DashboardController extends Controller
{
    public function index()
    {
        $sales = Order::selectRaw('DATE(created_at) d, SUM(total) t')->where('status', '!=', 'cancelled')
            ->where('created_at', '>=', now()->subDays(6)->startOfDay())->groupBy('d')->pluck('t', 'd');
        $labels = $data = [];
        for ($i = 6; $i >= 0; $i--) {
            $d = now()->subDays($i)->toDateString();
            $labels[] = now()->subDays($i)->format('d M');
            $data[] = (int) ($sales[$d] ?? 0);
        }
        return view('staff.dashboard', [
            'products' => Product::count(), 'categories' => Category::count(),
            'customers' => User::where('role', 'customer')->count(), 'orders' => Order::count(),
            'revenue' => Order::where('status', '!=', 'cancelled')->sum('total'),
            'latest' => Order::with('user')->latest()->take(5)->get(), 'labels' => $labels, 'data' => $data,
        ]);
    }
}
