<?php
namespace App\Http\Controllers\Staff;

use App\Http\Controllers\Controller;
use App\Models\User;

class CustomerController extends Controller
{
    public function index() { return view('staff.customers.index', ['customers' => User::where('role', 'customer')->withCount('orders')->latest()->paginate(12)]); }

    public function show(User $user)
    {
        abort_unless($user->role === 'customer', 404);
        return view('staff.customers.show', ['customer' => $user, 'orders' => $user->orders()->latest()->get()]);
    }
}
