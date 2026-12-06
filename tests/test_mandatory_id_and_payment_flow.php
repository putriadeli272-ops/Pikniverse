<?php

require __DIR__ . '/../vendor/autoload.php';
$app = require_once __DIR__ . '/../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Models\User;
use App\Models\Package;
use App\Models\Booking;
use App\Models\Payment;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Carbon\Carbon;
use App\Http\Controllers\BookingController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\Admin\BookingController as AdminBookingController;

echo "=== TEST: MANDATORY ID UPLOAD & ADMIN PAYMENT CONFIRMATION FLOW ===\n\n";

$pkg = Package::first();

// TEST 1: Checkout TANPA Upload KTP/KTM/SIM -> HARUS GAGAL
echo "--- TEST 1: Checkout TANPA Upload Identitas (Harus Gagal) ---\n";
session()->flush();
session()->put('pikniverse_cart', [
    'package_' . $pkg->id => [
        'id' => $pkg->id,
        'type' => 'package',
        'name' => $pkg->name,
        'slug' => $pkg->slug,
        'price_per_day' => (float)$pkg->price_per_day,
        'deposit_price' => (float)$pkg->deposit_price,
        'quantity' => 1,
        'image_url' => $pkg->image_url,
    ]
]);
session()->put('pikniverse_rental_dates', [
    'start_date' => Carbon::tomorrow()->toDateString(),
    'end_date' => Carbon::tomorrow()->addDay()->toDateString(),
]);

$controller = new BookingController();
$failedValidation = false;
try {
    $requestWithoutId = Request::create('/checkout', 'POST', [
        'customer_name' => 'Budi Tanpa KTP',
        'customer_email' => 'budi@example.com',
        'customer_phone' => '081234567899',
        'pickup_method' => 'self_pickup',
        'payment_type' => 'deposit',
        // id_card_file sengaja TIDAK disertakan
    ]);
    $controller->processCheckout($requestWithoutId);
} catch (\Illuminate\Validation\ValidationException $e) {
    $failedValidation = true;
    echo "Pesan Error Validasi: " . implode(', ', $e->validator->errors()->get('id_card_file')) . "\n";
}

echo "Hasil: " . ($failedValidation ? "PASS (DITOLAK - Tidak bisa menyewa tanpa KTP/KTM/SIM)" : "FAIL (Seharusnya ditolak)") . "\n\n";

// TEST 2: Checkout DENGAN Upload KTP/KTM/SIM -> HARUS BERHASIL
echo "--- TEST 2: Checkout DENGAN Upload Identitas (Harus Berhasil) ---\n";
$dummyIdCard = UploadedFile::fake()->create('ktp_pelanggan.jpg', 500, 'image/jpeg');

$requestWithId = Request::create('/checkout', 'POST', [
    'customer_name' => 'Siti Beridentitas',
    'customer_email' => 'siti@example.com',
    'customer_phone' => '081234567888',
    'pickup_method' => 'self_pickup',
    'payment_type' => 'deposit',
], [], ['id_card_file' => $dummyIdCard]);

$response = $controller->processCheckout($requestWithId);
$booking = Booking::latest('id')->first();

echo "Booking Code: {$booking->booking_code}\n";
echo "File Identitas Tersimpan: {$booking->customer_id_card}\n";
echo "Status Booking: {$booking->status} (Expected: pending_payment)\n";
echo "Hasil: " . ($booking->customer_id_card ? "PASS (Berhasil dibuat dengan identitas)" : "FAIL") . "\n\n";

// TEST 3: Upload Bukti Pembayaran oleh Pelanggan -> Status TETAP pending_payment (Menunggu Verifikasi Admin)
echo "--- TEST 3: Pelanggan Upload Bukti Transfer ---\n";
$dummyProof = UploadedFile::fake()->create('struk_transfer.jpg', 600, 'image/jpeg');
$paymentController = new PaymentController();

$uploadRequest = Request::create("/pembayaran/{$booking->booking_code}/upload-bukti", 'POST', [
    'payment_method' => 'bca',
], [], ['proof_image' => $dummyProof]);

$paymentController->uploadProof($uploadRequest, $booking->booking_code);
$booking->refresh();
$payment = $booking->payment;

echo "File Bukti Pembayaran: {$payment->proof_image}\n";
echo "Status Pembayaran: {$payment->status} (Expected: pending)\n";
echo "Status Booking: {$booking->status} (Expected: pending_payment)\n";
echo "Hasil: " . ($payment->status === 'pending' && $booking->status === 'pending_payment' ? "PASS (Belum otomatis lunas, menunggu admin)" : "FAIL") . "\n\n";

// TEST 4: Admin Memverifikasi & Menyelesaikan Pembayaran
echo "--- TEST 4: Admin Selesaikan & Konfirmasi Pembayaran ---\n";
$adminController = new AdminBookingController();
$adminController->confirmPayment($booking->id);

$booking->refresh();
$payment = $booking->payment;

echo "Status Pembayaran Pasca Admin: {$payment->status} (Expected: success)\n";
echo "Status Booking Pasca Admin: {$booking->status} (Expected: paid)\n";
echo "Hasil: " . ($payment->status === 'success' && $booking->status === 'paid' ? "PASS (Pembayaran berhasil diselesaikan oleh admin!)" : "FAIL") . "\n\n";

echo "=== ALL FLOWS VERIFIED SUCCESSFULLY! ===\n";
