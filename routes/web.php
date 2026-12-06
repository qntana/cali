<?php
use App\Http\Controllers\{AuthController, CartController, HomeController, OrderController};
use App\Http\Controllers\Staff;
use App\Http\Middleware\RoleMiddleware;
use Illuminate\Support\Facades\Route;

Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/menu', [HomeController::class, 'menu'])->name('menu');
Route::get('/mulai', fn () => view('start'))->name('start');
Route::post('/pesanan-untuk', [\App\Http\Controllers\TableController::class, 'context'])->name('order.context');
Route::get('/meja/{token}', [\App\Http\Controllers\TableController::class, 'scan'])->name('table.scan');
Route::get('/menu/{product}', [HomeController::class, 'show'])->name('product.show');

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);
});
Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth')->name('logout');

// ===== PEMESANAN (tamu & customer, tanpa login) =====
Route::get('/cart', [CartController::class, 'index'])->name('cart');
Route::post('/cart/{product}', [CartController::class, 'add'])->name('cart.add');
Route::patch('/cart/item/{id}', [CartController::class, 'update'])->name('cart.update');
Route::delete('/cart/item/{id}', [CartController::class, 'remove'])->name('cart.remove');
Route::get('/checkout', [OrderController::class, 'checkout'])->name('checkout');
Route::post('/checkout', [OrderController::class, 'store'])->name('checkout.store');
Route::get('/order/{code}', [OrderController::class, 'view'])->name('order.view');
Route::get('/track', [OrderController::class, 'trackForm'])->name('track');
Route::post('/track', [OrderController::class, 'track'])->middleware('throttle:10,1')->name('track.check');

// ===== CUSTOMER (riwayat pesanan, wajib login) =====
Route::middleware(['auth', RoleMiddleware::class . ':customer'])->group(function () {
    Route::get('/orders', [OrderController::class, 'index'])->name('orders');
    Route::get('/orders/{order}', [OrderController::class, 'show'])->name('orders.show');
});

// ===== STAFF =====
Route::middleware(['auth', RoleMiddleware::class . ':staff'])->prefix('staff')->name('staff.')->group(function () {
    Route::get('/', [Staff\DashboardController::class, 'index'])->name('dashboard');
    Route::resource('products', Staff\ProductController::class)->except('show');
    Route::resource('tables', Staff\TableController::class)->only(['index', 'store', 'destroy']);
    Route::resource('categories', Staff\CategoryController::class)->except('show');
    Route::get('orders', [Staff\OrderController::class, 'index'])->name('orders.index');
    Route::get('orders/{order}', [Staff\OrderController::class, 'show'])->name('orders.show');
    Route::patch('orders/{order}/status', [Staff\OrderController::class, 'status'])->name('orders.status');
    Route::get('customers', [Staff\CustomerController::class, 'index'])->name('customers.index');
    Route::get('customers/{user}', [Staff\CustomerController::class, 'show'])->name('customers.show');
    Route::get('report', [Staff\ReportController::class, 'index'])->name('report');
    Route::get('profile', [Staff\ProfileController::class, 'edit'])->name('profile');
    Route::put('profile', [Staff\ProfileController::class, 'update'])->name('profile.update');
});
