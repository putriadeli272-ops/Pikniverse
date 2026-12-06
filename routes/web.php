<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\CatalogController;
use App\Http\Controllers\PackageController;
use App\Http\Controllers\BookingController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\TrackingController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ArScannerController;

// Admin Controllers
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\ItemController as AdminItemController;
use App\Http\Controllers\Admin\PackageController as AdminPackageController;
use App\Http\Controllers\Admin\BookingController as AdminBookingController;
use App\Http\Controllers\Admin\ReturnController as AdminReturnController;
use App\Http\Controllers\Admin\ReportController as AdminReportController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// Public / Customer Routes
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/ar-scanner', [ArScannerController::class, 'index'])->name('ar.scanner');
Route::get('/katalog', [CatalogController::class, 'index'])->name('catalog');
Route::get('/katalog/{slug}', [CatalogController::class, 'show'])->name('catalog.show');
Route::get('/paket', [PackageController::class, 'index'])->name('packages.index');
Route::get('/paket/{slug}', [PackageController::class, 'show'])->name('packages.show');

// Cart & Checkout
Route::get('/keranjang', [BookingController::class, 'cart'])->name('cart');
Route::post('/keranjang/tambah', [BookingController::class, 'addToCart'])->name('cart.add');
Route::post('/keranjang/klaim-reward', [BookingController::class, 'claimReward'])->name('cart.claim_reward');
Route::post('/keranjang/update', [BookingController::class, 'updateCart'])->name('cart.update');
Route::get('/keranjang/hapus/{key}', [BookingController::class, 'removeFromCart'])->name('cart.remove');
Route::get('/checkout', [BookingController::class, 'checkout'])->name('checkout');
Route::post('/checkout', [BookingController::class, 'processCheckout'])->name('checkout.process');

// Payment & Invoice
Route::get('/pembayaran/{booking_code}', [PaymentController::class, 'show'])->name('payment.show');
Route::post('/pembayaran/{booking_code}/simulasi', [PaymentController::class, 'simulatePayment'])->name('payment.simulate');
Route::post('/pembayaran/{booking_code}/upload-bukti', [PaymentController::class, 'uploadProof'])->name('payment.upload_proof');
Route::get('/invoice/{booking_code}', [PaymentController::class, 'invoice'])->name('invoice');

// Tracking
Route::get('/lacak-pesanan', [TrackingController::class, 'index'])->name('tracking');

// Customer Authentication
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');
Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register'])->name('register.post');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Admin Authentication (Portal Terpisah)
Route::get('/admin/login', [AuthController::class, 'showAdminLogin'])->name('admin.login');
Route::post('/admin/login', [AuthController::class, 'adminLogin'])->name('admin.login.post');
Route::post('/admin/logout', [AuthController::class, 'adminLogout'])->name('admin.logout');

// Admin Backoffice (Protected)
Route::prefix('admin')->name('admin.')->middleware(['auth', 'admin'])->group(function () {
    Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');

    // Master Items
    Route::resource('items', AdminItemController::class);

    // Master Packages
    Route::resource('packages', AdminPackageController::class);

    // Bookings Management
    Route::get('/bookings', [AdminBookingController::class, 'index'])->name('bookings.index');
    Route::get('/bookings/{id}', [AdminBookingController::class, 'show'])->name('bookings.show');
    Route::post('/bookings/{id}/confirm-payment', [AdminBookingController::class, 'confirmPayment'])->name('bookings.confirm_payment');
    Route::post('/bookings/{id}/handover', [AdminBookingController::class, 'handover'])->name('bookings.handover');
    Route::post('/bookings/{id}/cancel', [AdminBookingController::class, 'cancel'])->name('bookings.cancel');

    // Returns, Penalties & Refunds
    Route::get('/returns', [AdminReturnController::class, 'index'])->name('returns.index');
    Route::get('/returns/create/{booking_id}', [AdminReturnController::class, 'create'])->name('returns.create');
    Route::post('/returns/store/{booking_id}', [AdminReturnController::class, 'store'])->name('returns.store');
    Route::post('/returns/{id}/process-refund', [AdminReturnController::class, 'processRefund'])->name('returns.process_refund');

    // Financial Reports
    Route::get('/reports', [AdminReportController::class, 'index'])->name('reports.index');
});
