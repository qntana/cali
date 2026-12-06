<?php
namespace App\Http\Controllers\Staff;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\Request;

class ReportController extends Controller
{
    public function index(Request $r)
    {
        $r->validate(['from' => 'nullable|date', 'to' => 'nullable|date|after_or_equal:from']);
        $q = Order::with('user')->where('status', '!=', 'cancelled')
            ->when($r->from, fn ($q) => $q->whereDate('created_at', '>=', $r->from))
            ->when($r->to, fn ($q) => $q->whereDate('created_at', '<=', $r->to));
        return view('staff.report', ['orders' => (clone $q)->latest()->get(), 'count' => (clone $q)->count(), 'revenue' => (clone $q)->sum('total')]);
    }
}
