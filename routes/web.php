<?php

use App\Http\Controllers\Customer\MenuController;
use App\Http\Controllers\Customer\CartController;
use App\Http\Controllers\Customer\CheckoutController;
use App\Http\Controllers\Customer\PaymentController;
use App\Http\Controllers\Customer\TableController;
use App\Http\Controllers\Customer\ReceiptController;
use App\Http\Controllers\Customer\OrderController as CustomerOrderController;
use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\AccountController;
use App\Http\Controllers\Admin\CashierController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\FcmController;
use App\Http\Controllers\Admin\OrderController;
use App\Http\Controllers\Admin\PasswordResetController;
use App\Http\Controllers\Admin\MenuController as AdminMenuController;
use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\SettingController;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Storage;

// Penyajian file upload (foto menu) dari disk public — aman di Wasmer Edge Volume meski tanpa symlink public/storage
Route::get('/media/{path}', function (string $path) {
    if (str_contains($path, '..') || str_contains($path, '\\')) {
        abort(404);
    }
    $clean = ltrim($path, '/');
    abort_unless($clean !== '' && Storage::disk('public')->exists($clean), 404);
    return Storage::disk('public')->response($clean, null, [
        'Cache-Control' => 'public, max-age=86400',
    ]);
})->where('path', '.*')->name('media.show');

// ============================================================
// CUSTOMER ROUTES (public, no login required)
// ============================================================
Route::get('/', [MenuController::class, 'dashboard'])->name('customer.dashboard');
Route::get('/menu/{type}', [MenuController::class, 'index'])->name('customer.menu')->where('type', 'food|drink');

// QR Meja: scan di meja -> nomor meja terisi otomatis
Route::get('/meja/reset', [TableController::class, 'reset'])->name('customer.table.reset');
Route::get('/meja/{number}', [TableController::class, 'scan'])->name('customer.table.scan');

// Struk digital (token acak, hanya setelah lunas)
Route::get('/struk/{token}', [ReceiptController::class, 'show'])->name('customer.receipt');

// Cart
Route::prefix('cart')->name('customer.cart.')->group(function () {
    Route::get('/', [CartController::class, 'index'])->name('index');
    Route::post('/add', [CartController::class, 'add'])->name('add');
    Route::patch('/update', [CartController::class, 'update'])->name('update');
    Route::delete('/remove', [CartController::class, 'remove'])->name('remove');
    Route::delete('/clear', [CartController::class, 'clear'])->name('clear');
    Route::get('/count', [CartController::class, 'count'])->name('count');
});

// Checkout & Orders
Route::get('/checkout', [CheckoutController::class, 'index'])->name('customer.checkout');
Route::post('/checkout', [CheckoutController::class, 'store'])->name('customer.checkout.store');
Route::get('/order/success/{orderCode}', [CheckoutController::class, 'orderSuccess'])->name('customer.order.success');

// Customer Order Status & Tracking
Route::get('/orders', [CustomerOrderController::class, 'index'])->name('customer.orders.index');
Route::get('/orders/{orderCode}', [CustomerOrderController::class, 'show'])->name('customer.orders.show');
Route::get('/api/orders/{orderCode}/status', [CustomerOrderController::class, 'statusApi'])->name('customer.orders.status-api');

// Payment (QRIS Statis GoPay Merchant)
Route::get('/payment/{orderCode}', [PaymentController::class, 'page'])->name('customer.payment.page');
Route::post('/payment/{orderCode}/confirm', [PaymentController::class, 'confirmStaticPayment'])->name('customer.payment.confirm');
Route::get('/payment/{orderCode}/status', [PaymentController::class, 'checkStatus'])->name('customer.payment.status');

// [MIDTRANS - DINONAKTIFKAN SEMENTARA, BUKA KOMENTAR JIKA DIPAKAI LAGI]
// Route::match(['get', 'post'], '/midtrans/notification', [PaymentController::class, 'notification'])
//     ->name('midtrans.notification')
//     ->withoutMiddleware([
//         \Illuminate\Cookie\Middleware\EncryptCookies::class,
//         \Illuminate\Cookie\Middleware\AddQueuedCookiesToResponse::class,
//         \Illuminate\Session\Middleware\StartSession::class,
//         \Illuminate\View\Middleware\ShareErrorsFromSession::class,
//         \Illuminate\Foundation\Http\Middleware\ValidateCsrfToken::class,
//         \Illuminate\Foundation\Http\Middleware\VerifyCsrfToken::class,
//     ]);

// Firebase Cloud Messaging Service Worker (dinamis membaca config Firebase dari .env / Secrets)
Route::get('/firebase-messaging-sw.js', [FcmController::class, 'serviceWorker'])->name('firebase.sw');

// Reset Password via Email (Admin & Kasir)
Route::get('/admin/forgot-password', [PasswordResetController::class, 'showForgotForm'])->name('password.request');
Route::post('/admin/forgot-password', [PasswordResetController::class, 'sendResetLink'])
    ->middleware('throttle:5,1')
    ->name('password.email');
Route::get('/admin/reset-password/{token}', [PasswordResetController::class, 'showResetForm'])->name('password.reset');
Route::post('/admin/reset-password', [PasswordResetController::class, 'resetPassword'])
    ->middleware('throttle:5,1')
    ->name('password.update');

// ============================================================
// PANEL ADMIN & KASIR
// ============================================================
Route::prefix('admin')->name('admin.')->group(function () {

    // Auth publik (Login bersama + Daftar khusus Kasir)
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.post')
        ->middleware('throttle:5,1');
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->name('register.post')
        ->middleware('throttle:5,1');
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    // Area bersama untuk Admin & Kasir (dashboard otomatis sesuai role + ganti password sendiri)
    Route::middleware('staff')->group(function () {
        Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
        Route::get('/account', [AccountController::class, 'edit'])->name('account');
        Route::put('/account/password', [AccountController::class, 'updatePassword'])->name('account.password');

        // ====================================================
        // KHUSUS KASIR: Proses pesanan & terima pembayaran
        // ====================================================
        Route::middleware('role:kasir')->group(function () {
            Route::get('/poll-orders', [DashboardController::class, 'pollOrders'])->name('poll.orders');
            Route::post('/fcm-token', [FcmController::class, 'storeToken'])->name('fcm.store');
            Route::delete('/fcm-token', [FcmController::class, 'destroyToken'])->name('fcm.destroy');
            Route::post('/fcm-test', [FcmController::class, 'sendTest'])->name('fcm.test');

            Route::prefix('orders')->name('orders.')->group(function () {
                Route::get('/', [OrderController::class, 'index'])->name('index');
                Route::get('/lookup', [OrderController::class, 'lookupByCode'])->name('lookup');
                Route::get('/{order}', [OrderController::class, 'show'])->name('show');
                Route::patch('/{order}/status', [OrderController::class, 'updateStatus'])->name('update-status');
                Route::patch('/{order}/cash-paid', [OrderController::class, 'markCashPaid'])->name('cash-paid');
            });
        });

        // ====================================================
        // KHUSUS ADMIN: Menu, Kategori, Akun Kasir, PPN, QR Meja
        // ====================================================
        Route::middleware('role:admin')->group(function () {
            // Kelola Menu (CRUD + ketersediaan)
            Route::resource('menus', AdminMenuController::class);
            Route::patch('/menus/{menu}/toggle', [AdminMenuController::class, 'toggleAvailability'])->name('menus.toggle');

            // Kelola Kategori
            Route::resource('categories', CategoryController::class)->except(['show']);

            // Approval & Kelola Akun Kasir
            Route::prefix('cashiers')->name('cashiers.')->group(function () {
                Route::get('/', [CashierController::class, 'index'])->name('index');
                Route::patch('/{user}/approve', [CashierController::class, 'approve'])->name('approve');
                Route::patch('/{user}/reject', [CashierController::class, 'reject'])->name('reject');
                Route::patch('/{user}/toggle', [CashierController::class, 'toggle'])->name('toggle');
                Route::delete('/{user}', [CashierController::class, 'destroy'])->name('destroy');
            });

            // Pengaturan QRIS (per divisi) + PPN & QR Meja (khusus Super Admin)
            Route::get('/settings', [SettingController::class, 'index'])->name('settings');
            Route::put('/settings/qris', [SettingController::class, 'updateQris'])->name('settings.qris');

            Route::middleware('super')->group(function () {
                Route::put('/settings', [SettingController::class, 'update'])->name('settings.update');
                Route::get('/tables', [SettingController::class, 'tables'])->name('tables');
                Route::put('/tables', [SettingController::class, 'updateTables'])->name('tables.update');
            });
        });
    });
});
