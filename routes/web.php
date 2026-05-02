<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ChatController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\PenjualController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\ReviewController;
use App\Http\Controllers\SellerController;
use App\Http\Controllers\WishlistController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\CourierController;
use App\Http\Controllers\WithdrawalController;
use Illuminate\Support\Facades\Route;

/* ──────── PUBLIC ──────── */
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/produk/{product}', [HomeController::class, 'show'])->name('products.show');
Route::get('/toko/{user}', [SellerController::class, 'show'])->name('seller.show');

// Midtrans Webhook (Public)
Route::post('/midtrans/callback', [OrderController::class, 'callback']);

/* ──────── AUTH ──────── */
Route::middleware('guest')->group(function () {
    Route::get('/login',  [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
    Route::get('/register',  [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);
    
    // Register khusus Kurir
    Route::get('/register/kurir', [AuthController::class, 'showCourierRegister'])->name('register.kurir');
    Route::post('/register/kurir', [AuthController::class, 'registerCourier']);
});

Route::post('/logout', [AuthController::class, 'logout'])->name('logout')->middleware('auth');

/* ──────── GENERAL AUTHENTICATED ──────── */
Route::middleware('auth')->group(function () {
    // Profile
    Route::prefix('profil')->name('profile.')->group(function () {
        Route::get('/',       [ProfileController::class, 'edit'])->name('edit');
        Route::put('/',       [ProfileController::class, 'update'])->name('update');
        Route::put('/password', [ProfileController::class, 'updatePassword'])->name('password');
    });

    // Chat
    Route::prefix('chat')->name('chat.')->group(function () {
        Route::get('/',                        [ChatController::class, 'index'])->name('index');
        Route::get('/mulai/{product}',         [ChatController::class, 'start'])->name('start');
        Route::get('/unread/count',            [ChatController::class, 'unreadCount'])->name('unread');
        Route::get('/{conversation}',          [ChatController::class, 'show'])->name('show');
        Route::post('/{conversation}/send',    [ChatController::class, 'send'])->name('send');
        Route::get('/{conversation}/poll',     [ChatController::class, 'poll'])->name('poll');
    });

    // Notifications
    Route::prefix('notifikasi')->name('notifications.')->group(function () {
        Route::get('/', [NotificationController::class, 'index'])->name('index');
        Route::post('/{id}/read', [NotificationController::class, 'markAsRead'])->name('read');
        Route::post('/read-all', [NotificationController::class, 'markAllAsRead'])->name('read-all');
    });

    // Wishlist
    Route::get('/wishlist', [WishlistController::class, 'index'])->name('wishlist.index');
    Route::post('/wishlist/{product}', [WishlistController::class, 'toggle'])->name('wishlist.toggle');

    // Review & Report
    Route::post('/produk/{product}/review', [ReviewController::class, 'store'])->name('products.review');
    Route::post('/produk/{product}/report', [ReportController::class, 'store'])->name('products.report');

    // Orders & Payment
    Route::get('/checkout/{product}', [OrderController::class, 'checkout'])->name('orders.checkout');
    Route::post('/order/{product}', [OrderController::class, 'store'])->name('orders.store');
    Route::get('/pesanan/saya', [OrderController::class, 'history'])->name('orders.history');
    Route::get('/pesanan/{order}', [OrderController::class, 'show'])->name('orders.show');
    Route::get('/pesanan/{order}/sukses', [OrderController::class, 'success'])->name('orders.success');
    Route::post('/pesanan/{order}/proses', [OrderController::class, 'process'])->name('orders.process');
    Route::post('/pesanan/{order}/selesai', [OrderController::class, 'complete'])->name('orders.complete');
    
    // Testing Only: Simulasi Bayar Berhasil (Karena Localhost)
    Route::post('/pesanan/{order}/simulate-paid', function(\App\Models\Order $order) {
        if($order->status == 'pending') {
            $order->update(['status' => 'paid']);
            $order->product->update(['status' => 'sold', 'buyer_id' => $order->buyer_id]);
            return back()->with('success', 'Simulasi Berhasil: Pesanan sekarang sudah berstatus dibayar.');
        }
        return back();
    })->name('orders.simulate_paid');

    // Wallet & Withdrawals
    Route::get('/wallet', [WithdrawalController::class, 'index'])->name('wallet.index');
    Route::post('/withdraw', [WithdrawalController::class, 'store'])->name('withdraw.store');
});

/* ──────── KURIR ──────── */
Route::middleware(['auth', 'role:kurir'])->prefix('kurir')->name('kurir.')->group(function () {
    Route::get('/dashboard', [CourierController::class, 'dashboard'])->name('dashboard');
    Route::post('/pesanan/{order}/pickup', [CourierController::class, 'pickup'])->name('pickup');
    Route::post('/pesanan/{order}/deliver', [CourierController::class, 'deliver'])->name('deliver');
});

/* ──────── PENJUAL ──────── */
Route::middleware(['auth', 'role:penjual'])->prefix('penjual')->name('penjual.')->group(function () {
    Route::get('/dashboard',                     [PenjualController::class, 'dashboard'])->name('dashboard');
    Route::get('/produk/tambah',                 [PenjualController::class, 'create'])->name('products.create');
    Route::post('/produk',                       [PenjualController::class, 'store'])->name('products.store');
    Route::get('/produk/{product}/edit',         [PenjualController::class, 'edit'])->name('products.edit');
    Route::put('/produk/{product}',              [PenjualController::class, 'update'])->name('products.update');
    Route::delete('/produk/{product}',           [PenjualController::class, 'destroy'])->name('products.destroy');
    Route::patch('/produk/{product}/sold',       [PenjualController::class, 'markSold'])->name('products.sold');
    Route::delete('/produk/{product}/foto/{idx}',[PenjualController::class, 'destroyPhoto'])->name('products.photo.destroy');
});

/* ──────── ADMIN ──────── */
Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('dashboard');

    // Users
    Route::get('/users',                [AdminController::class, 'users'])->name('users');
    Route::get('/users/tambah',         [AdminController::class, 'createUser'])->name('users.create');
    Route::post('/users',               [AdminController::class, 'storeUser'])->name('users.store');
    Route::get('/users/{user}/edit',    [AdminController::class, 'editUser'])->name('users.edit');
    Route::put('/users/{user}',         [AdminController::class, 'updateUser'])->name('users.update');
    Route::delete('/users/{user}',      [AdminController::class, 'destroyUser'])->name('users.destroy');

    // Products
    Route::get('/produk',                     [AdminController::class, 'products'])->name('products');
    Route::get('/produk/{product}',           [AdminController::class, 'showProduct'])->name('products.show');
    Route::patch('/produk/{product}/approve', [AdminController::class, 'approveProduct'])->name('products.approve');
    Route::patch('/produk/{product}/reject',  [AdminController::class, 'rejectProduct'])->name('products.reject');

    // Categories
    Route::get('/kategori',                       [AdminController::class, 'categories'])->name('categories');
    Route::post('/kategori',                      [AdminController::class, 'storeCategory'])->name('categories.store');
    Route::put('/kategori/{category}',            [AdminController::class, 'updateCategory'])->name('categories.update');
    Route::delete('/kategori/{category}',         [AdminController::class, 'destroyCategory'])->name('categories.destroy');

    // Reports
    Route::get('/laporan',                        [ReportController::class, 'index'])->name('reports.index');
    Route::patch('/laporan/{report}/resolve',     [ReportController::class, 'resolve'])->name('reports.resolve');

    // Withdrawals
    Route::get('/penarikan', [AdminController::class, 'withdrawals'])->name('withdrawals');
    Route::post('/penarikan/{withdrawal}/approve', [AdminController::class, 'approveWithdrawal'])->name('withdrawals.approve');
    Route::post('/penarikan/{withdrawal}/reject',  [AdminController::class, 'rejectWithdrawal'])->name('withdrawals.reject');
});
